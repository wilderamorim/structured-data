import { existsSync, mkdirSync, readFileSync, writeFileSync } from 'node:fs'
import { dirname, extname, join, posix, resolve } from 'node:path'

/**
 * The site as Markdown, for programs that read text better than HTML: one .md next to each page, an llms.txt with the
 * list of them (https://llmstxt.org) and an llms-full.txt with everything, in each language.
 */

export type Section = { text: string; pages: string[] }

export type Edition = {
  /** The folder of the language, such as "pt/". */
  folder: string
  title: string
  summary: string
  /** What is said before the list. */
  notes: string[]
  sections: Section[]
  /** The list of the other language. */
  other: { heading: string; text: string; path: string }
}

type Page = { title: string; description: string; markdown: string }

type Hero = { name: string; text: string; tagline: string }

type Feature = { title: string; details: string; link?: string; linkText?: string }

export type Frontmatter = { title?: string; description?: string; hero?: Hero; features?: Feature[] }

const REPOSITORY = 'https://github.com/wilderamorim/structured-data/blob/master/'

export function writeMarkdown(options: {
  source: string
  output: string
  /** The address of the site, with a slash at the end. */
  site: string
  frontmatter: Map<string, Frontmatter>
  editions: Edition[]
}): void {
  const { source, output, site, frontmatter, editions } = options
  const known = new Set(frontmatter.keys())
  const pages = new Map<string, Page>()

  for (const [path, data] of frontmatter) {
    pages.set(path, read(source, path, data, site, known))
  }

  const write = (path: string, contents: string) => {
    mkdirSync(dirname(join(output, path)), { recursive: true })
    writeFileSync(join(output, path), contents)
  }

  for (const [path, page] of pages) {
    write(path, page.markdown)
  }

  for (const edition of editions) {
    const listed = edition.sections.flatMap(({ pages: paths }) => paths)
    const missing = [...known].filter(
      (path) => path.startsWith('pt/') === (edition.folder === 'pt/') && !path.endsWith('index.md') && !listed.includes(path),
    )

    if (missing.length > 0) {
      throw new Error(`Pages that are not in the sidebar, and would be missing in llms.txt: ${missing.join(', ')}`)
    }

    const introduction = [`# ${edition.title}`, `> ${edition.summary}`, ...edition.notes].join('\n\n')
    const lists = edition.sections.map(
      ({ text, pages: paths }) =>
        `## ${text}\n\n` +
        paths
          .map((path) => {
            const page = pages.get(path)

            if (page === undefined) {
              throw new Error(`The sidebar has a page that does not exist: ${path}`)
            }

            return `- [${page.title}](${site}${path}): ${page.description}`
          })
          .join('\n'),
    )
    const other = `## ${edition.other.heading}\n\n- [${edition.other.text}](${site}${edition.other.path})`

    write(`${edition.folder}llms.txt`, [introduction, ...lists, other].join('\n\n') + '\n')
    write(
      `${edition.folder}llms-full.txt`,
      [introduction, ...[`${edition.folder}index.md`, ...listed].map((path) => pages.get(path)!.markdown.trim())].join(
        '\n\n---\n\n',
      ) + '\n',
    )
  }
}

function read(source: string, path: string, data: Frontmatter, site: string, known: Set<string>): Page {
  const file = join(source, path)
  let text = expand(readFileSync(file, 'utf8').replace(/^---\n[\s\S]*?\n---\n/, ''), dirname(file))

  if (data.hero) {
    const features = (data.features ?? []).map(
      ({ title, details, link, linkText }) => `- **${title}**: ${details}${link ? ` [${linkText}](${link})` : ''}`,
    )
    text = [`# ${data.hero.name}: ${data.hero.text}`, data.hero.tagline, features.join('\n'), text.trim()].join('\n\n')
  }

  text = outsideCode(text, (prose) =>
    prose
      // Code the tests run and readers do not see.
      .replace(/^<!--[\s\S]*?-->\n?/gm, '')
      .replace(/^::: code-group\n|^:::\n?$/gm, '')
      .replace(/^::: (?:tip|info|warning|danger|details)(?: (.+))?$/gm, (_, title?: string) => (title ? `**${title}**\n` : ''))
      .replace(/(!?\[[^\]]*\]\()([^)\s]+)(\))/g, (_, start: string, target: string, end: string) => {
        return start + address(target, path, site, known) + end
      })
      .replace(/\n{3,}/g, '\n\n'),
  )
    .replace(/^(`{3,}[a-z]*) \[(.+)\]$/gm, '**$2**\n\n$1')
    .trim()

  const title = /^# (.+)$/m.exec(text)?.[1]

  const description = data.description ?? data.hero?.tagline

  if (title === undefined || !description) {
    throw new Error(`${path} needs a title and a description.`)
  }

  return { title, description, markdown: `${text}\n` }
}

/** Puts included files and snippets in the text. */
function expand(text: string, folder: string): string {
  const open = (path: string) => {
    const file = resolve(folder, path)

    if (!existsSync(file)) {
      throw new Error(`${file} does not exist.`)
    }

    return readFileSync(file, 'utf8').trim()
  }

  return text
    .replace(/^<!--@include: (.+)-->$/gm, (_, path: string) => expand(open(path), dirname(resolve(folder, path))))
    .replace(/^<<< (\S+)$/gm, (_, path: string) => `\`\`\`${extname(path).slice(1)}\n${open(path)}\n\`\`\``)
}

/** Changes the text and leaves the blocks of code as they are. */
function outsideCode(text: string, change: (prose: string) => string): string {
  const parts: string[] = []
  let last = 0

  // A comment may hold code of its own, so it is not split.
  for (const match of text.matchAll(/^<!--[\s\S]*?-->$|^(`{3,})[\s\S]*?^\1$/gm)) {
    if (match[1] === undefined) {
      continue
    }

    parts.push(change(text.slice(last, match.index)), match[0])
    last = match.index + match[0].length
  }

  parts.push(change(text.slice(last)))

  return parts.join('')
}

/** The full address of a link: the Markdown copy when it is a page of the site. */
function address(target: string, path: string, site: string, known: Set<string>): string {
  if (/^[a-z]+:|^#/.test(target)) {
    return target
  }

  const [link, anchor] = target.split('#')
  const absolute = link.startsWith('/') ? link.slice(1) : posix.normalize(posix.join(posix.dirname(path), link))
  const page = absolute === '' || absolute.endsWith('/') ? `${absolute}index.md` : `${absolute.replace(/\.(?:md|html)$/, '')}.md`

  if (known.has(page)) {
    return site + page + (anchor ? `#${anchor}` : '')
  }

  // An asset or a file of this module; the upgrade guide links to files of the repository.
  if (/\.(?:txt|svg|png)$/.test(absolute)) {
    return site + absolute
  }

  if (/^[A-Z]+\.md$/.test(link)) {
    return REPOSITORY + link
  }

  throw new Error(`${path} has a link to a page that does not exist: ${target}`)
}
