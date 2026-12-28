import { readFileSync } from 'node:fs'
import { defineConfig, type DefaultTheme } from 'vitepress'
import { writeMarkdown, type Edition, type Frontmatter } from './llms.mts'

const repository = 'https://github.com/wilderamorim/structured-data'

type Group = { en: string; pt: string; items: [slug: string, en: string, pt: string][] }

const guide: Group[] = [
  {
    en: 'Start here',
    pt: 'Comece aqui',
    items: [
      ['what-is-structured-data', 'What is structured data?', 'O que são dados estruturados?'],
      ['getting-started', 'Getting started', 'Primeiros passos'],
      ['choosing-a-recipe', 'Choosing a recipe', 'Qual receita usar'],
    ],
  },
  {
    en: 'Using the package',
    pt: 'Usando o pacote',
    items: [
      ['recipes', 'How recipes work', 'Como as receitas funcionam'],
      ['meta-tags', 'Meta tags', 'Meta tags'],
      ['any-type', 'Any schema.org type', 'Qualquer tipo do schema.org'],
      ['graph', 'Graphs and @id', 'Grafos e @id'],
      ['validation', 'Validation', 'Validação'],
      ['issue-codes', 'Issue codes', 'Códigos de problemas'],
    ],
  },
  {
    en: 'In your project',
    pt: 'No seu projeto',
    items: [
      ['laravel', 'Laravel', 'Laravel'],
      ['inertia-livewire', 'Inertia and Livewire', 'Inertia e Livewire'],
      ['separate-frontend', 'Separate front end', 'Front-end separado'],
      ['plain-php', 'Plain PHP', 'PHP puro'],
      ['ai-assistants', 'Use with AI assistants', 'Usar com assistentes de IA'],
    ],
  },
  {
    en: 'Good to know',
    pt: 'Bom saber',
    items: [
      ['security', 'Security', 'Segurança'],
      ['comparison', 'Compared with other packages', 'Comparação com outros pacotes'],
      ['limitations', 'Limitations', 'Limitações'],
      ['upgrading', 'Upgrading from 0.x', 'Migrar da versão 0.x'],
    ],
  },
]

const recipes: Group[] = [
  {
    en: 'Content',
    pt: 'Conteúdo',
    items: [
      ['article', 'Article', 'Artigo'],
      ['blog-post', 'Blog post', 'Post de blog'],
      ['news-article', 'News article', 'Notícia'],
      ['speakable', 'Speakable', 'Leitura em voz alta'],
      ['video', 'Video', 'Vídeo'],
      ['image-metadata', 'Image metadata', 'Metadados de imagem'],
      ['recipe', 'Recipe', 'Receita culinária'],
      ['movie', 'Movie', 'Filme'],
      ['carousel', 'Carousel', 'Carrossel'],
      ['dataset', 'Dataset', 'Conjunto de dados'],
    ],
  },
  {
    en: 'Shops',
    pt: 'Lojas',
    items: [
      ['product', 'Product', 'Produto'],
      ['product-group', 'Product with variants', 'Produto com variantes'],
      ['return-policy', 'Return policy', 'Política de devolução'],
      ['shipping-policy', 'Shipping policy', 'Política de frete'],
      ['loyalty-program', 'Loyalty program', 'Programa de fidelidade'],
      ['review', 'Review', 'Avaliação'],
      ['aggregate-rating', 'Aggregate rating', 'Média de avaliações'],
      ['software-app', 'Software app', 'Aplicativo'],
    ],
  },
  {
    en: 'Companies and people',
    pt: 'Empresas e pessoas',
    items: [
      ['organization', 'Organization', 'Organização'],
      ['website', 'Website', 'Site'],
      ['local-business', 'Local business', 'Negócio local'],
      ['restaurant', 'Restaurant', 'Restaurante'],
      ['service', 'Service', 'Serviço'],
      ['person', 'Person', 'Pessoa'],
      ['profile-page', 'Profile page', 'Página de perfil'],
      ['event', 'Event', 'Evento'],
      ['job-posting', 'Job posting', 'Vaga de emprego'],
      ['employer-rating', 'Employer rating', 'Avaliação de empregador'],
      ['vacation-rental', 'Vacation rental', 'Aluguel por temporada'],
    ],
  },
  {
    en: 'Community and education',
    pt: 'Comunidade e educação',
    items: [
      ['qa-page', 'Question page', 'Página de pergunta'],
      ['discussion-forum', 'Discussion forum', 'Fórum de discussão'],
      ['quiz', 'Flashcards', 'Cartões de estudo'],
      ['course', 'Course', 'Curso'],
      ['course-list', 'Course list', 'Lista de cursos'],
      ['math-solver', 'Math solver', 'Resolvedor de matemática'],
    ],
  },
  {
    en: 'Navigation and others',
    pt: 'Navegação e outros',
    items: [
      ['breadcrumb', 'Breadcrumb', 'Trilha de navegação'],
      ['book-feed', 'Book feed', 'Feed de livros'],
      ['faq-page', 'FAQ', 'Perguntas frequentes'],
      ['how-to', 'How-to', 'Passo a passo'],
    ],
  },
]

function sidebar(language: 'en' | 'pt'): DefaultTheme.SidebarMulti {
  const base = language === 'en' ? '' : '/pt'
  const groups = (section: string, list: Group[]) =>
    list.map((group) => ({
      text: group[language],
      items: group.items.map(([slug, en, pt]) => ({
        text: language === 'en' ? en : pt,
        link: `${base}/${section}/${slug}`,
      })),
    }))

  return {
    [`${base}/guide/`]: groups('guide', guide),
    [`${base}/recipes/`]: groups('recipes', recipes),
  }
}

const search: DefaultTheme.LocalSearchOptions = {
  locales: {
    pt: {
      translations: {
        button: { buttonText: 'Buscar', buttonAriaLabel: 'Buscar' },
        modal: {
          displayDetails: 'Mostrar detalhes',
          resetButtonTitle: 'Limpar busca',
          backButtonTitle: 'Fechar busca',
          noResultsText: 'Nenhum resultado para',
          footer: { selectText: 'abrir', navigateText: 'navegar', closeText: 'fechar' },
        },
      },
    },
  },
}

const site = 'https://wilderamorim.github.io/structured-data/'

// The structured data of this site, written by the package with "composer docs".
const structuredData: Record<string, string> = JSON.parse(
  readFileSync(new URL('../parts/site.json', import.meta.url), 'utf8'),
)

// What the Markdown copies need from the frontmatter, collected while the pages are built.
const frontmatter = new Map<string, Frontmatter>()

function edition(language: 'en' | 'pt'): Edition {
  const folder = language === 'en' ? '' : 'pt/'
  const sections = ([['guide', guide], ['recipes', recipes]] as const).flatMap(([section, groups]) =>
    groups.map((group) => ({
      text: section === 'guide' ? group[language] : `${language === 'en' ? 'Recipes' : 'Receitas'}: ${group[language]}`,
      pages: group.items.map(([slug]) => `${folder}${section}/${slug}.md`),
    })),
  )

  return language === 'en'
    ? {
        folder,
        sections,
        title: 'Structured Data',
        summary:
          'PHP package (elephpant/structured-data) that writes schema.org structured data as JSON-LD and the meta tags of a page, for Laravel or plain PHP, and checks them against the rules of Google.',
        notes: [
          'Requires PHP 8.3. Laravel 12 and 13 are supported and optional. Install with `composer require elephpant/structured-data`.',
          'Use only values the page has: never make up ratings, prices or dates to silence a warning. Structured data does not improve the position of a page.',
        ],
        other: { heading: 'Optional', text: 'This documentation in Portuguese', path: 'pt/llms.txt' },
      }
    : {
        folder,
        sections,
        title: 'Structured Data',
        summary:
          'Pacote PHP (elephpant/structured-data) que escreve dados estruturados do schema.org em JSON-LD e as meta tags da página, no Laravel ou em PHP puro, e confere com as regras do Google.',
        notes: [
          'Precisa do PHP 8.3. Laravel 12 e 13 funcionam e são opcionais. Instale com `composer require elephpant/structured-data`.',
          'Use só valores que a página tem: nunca invente notas, preços ou datas para calar um aviso. Dados estruturados não melhoram a posição da página.',
        ],
        other: { heading: 'Optional', text: 'Esta documentação em inglês', path: 'llms.txt' },
      }
}

export default defineConfig({
  title: 'Structured Data',
  base: '/structured-data/',
  srcExclude: ['superpowers/**', 'parts/**', 'README.md'],
  cleanUrls: true,
  sitemap: { hostname: site },
  head: [
    ['link', { rel: 'icon', type: 'image/svg+xml', href: '/structured-data/logo.svg' }],
    ['meta', { name: 'theme-color', content: '#0f766e' }],
  ],
  transformPageData: (pageData) => {
    frontmatter.set(pageData.relativePath, pageData.frontmatter)
  },
  buildEnd: ({ srcDir, outDir, pages }) =>
    writeMarkdown({
      source: srcDir,
      output: outDir,
      site,
      frontmatter: new Map(pages.map((page) => [page, frontmatter.get(page) ?? {}])),
      editions: [edition('en'), edition('pt')],
    }),
  transformHead: ({ pageData, siteData, title, description }) => {
    const page = pageData.relativePath
    const json = structuredData[page]
    const url = site + page.replace(/(^|\/)index\.md$/, '$1').replace(/\.md$/, '')

    // The 404 page has no address of its own.
    if (json === undefined) {
      return []
    }

    return [
      ['link', { rel: 'canonical', href: url }],
      ['link', { rel: 'alternate', type: 'text/markdown', href: site + page }],
      ['meta', { property: 'og:type', content: 'website' }],
      ['meta', { property: 'og:site_name', content: siteData.title }],
      ['meta', { property: 'og:url', content: url }],
      ['meta', { property: 'og:title', content: pageData.title || title }],
      ['meta', { property: 'og:description', content: description }],
      ['meta', { property: 'og:image', content: `${site}og.png` }],
      ['meta', { property: 'og:image:width', content: '1200' }],
      ['meta', { property: 'og:image:height', content: '630' }],
      ['meta', { name: 'twitter:card', content: 'summary_large_image' }],
      ['script', { type: 'application/ld+json' }, json],
    ]
  },
  markdown: { theme: { light: 'github-light-high-contrast', dark: 'github-dark' } },
  themeConfig: {
    logo: '/logo.svg',
    search: { provider: 'local', options: search },
    socialLinks: [{ icon: 'github', link: repository }],
    outline: [2, 3],
  },
  locales: {
    root: {
      label: 'English',
      lang: 'en-US',
      description: 'schema.org structured data and meta tags for PHP and Laravel, with recipes for common pages and validation.',
      themeConfig: {
        nav: [
          { text: 'Guide', link: '/guide/what-is-structured-data', activeMatch: '^/guide/' },
          { text: 'Recipes', link: '/recipes/article', activeMatch: '^/recipes/' },
          { text: 'Changelog', link: `${repository}/blob/master/CHANGELOG.md` },
        ],
        sidebar: sidebar('en'),
        editLink: { pattern: `${repository}/edit/master/docs/:path`, text: 'Edit this page' },
        footer: { message: 'MIT License. Vocabulary by schema.org, CC BY-SA 3.0.', copyright: 'Wilder Amorim' },
        notFound: {
          title: 'PAGE NOT FOUND',
          quote: 'The address may have changed. The search finds any page of this site.',
          linkText: 'Go to the home page',
          linkLabel: 'Go to the home page',
        },
      },
    },
    pt: {
      label: 'Português',
      lang: 'pt-BR',
      link: '/pt/',
      description: 'Dados estruturados do schema.org e meta tags para PHP e Laravel, com receitas para páginas comuns e validação.',
      themeConfig: {
        nav: [
          { text: 'Guia', link: '/pt/guide/what-is-structured-data', activeMatch: '^/pt/guide/' },
          { text: 'Receitas', link: '/pt/recipes/article', activeMatch: '^/pt/recipes/' },
          { text: 'Mudanças', link: `${repository}/blob/master/CHANGELOG.md` },
        ],
        sidebar: sidebar('pt'),
        editLink: { pattern: `${repository}/edit/master/docs/:path`, text: 'Editar esta página' },
        footer: { message: 'Licença MIT. Vocabulário do schema.org, CC BY-SA 3.0.', copyright: 'Wilder Amorim' },
        outline: { level: [2, 3], label: 'Nesta página' },
        docFooter: { prev: 'Anterior', next: 'Próxima' },
        returnToTopLabel: 'Voltar ao topo',
        sidebarMenuLabel: 'Menu',
        darkModeSwitchLabel: 'Tema',
        lightModeSwitchTitle: 'Usar tema claro',
        darkModeSwitchTitle: 'Usar tema escuro',
        langMenuLabel: 'Mudar idioma',
        skipToContentLabel: 'Ir para o conteúdo',
        notFound: {
          title: 'PÁGINA NÃO ENCONTRADA',
          quote: 'O endereço pode ter mudado. A busca encontra qualquer página deste site.',
          linkText: 'Ir para o início',
          linkLabel: 'Ir para o início',
        },
      },
    },
  },
})
