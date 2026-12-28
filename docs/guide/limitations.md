---
description: What the package does not do and the cases where its result may surprise you.
---

# Limitations

## Out of scope

- Sitemaps, `robots.txt` and favicons. Use another package for them. They do not conflict with this one.
- SEO fields saved in the database. The values come from your models; the package has no table.
- Creating or measuring the image that social networks show.
- Microdata and RDFa. The package writes and reads JSON-LD only.
- Asking Google. The validator applies the documented rules. It does not know if a page was indexed or will have a rich
  result. The [Rich Results Test](https://search.google.com/test/rich-results) is the reference.

## Install size

The package takes about 9 MB on disk, most of it the schema.org types. PHP loads only the classes you use.

## Dates have to be in ISO 8601

`28/12/2026` is printed as it came and reported as an error. The package does not convert it.

## Carousel rules are opt-in

In a `Graph`, or in data read from a page, an `ItemList` is not checked as a carousel unless you ask for the profile.
[Validation](./validation#which-rules-are-used) shows how.

## A reference replaces the nested copy

In Laravel, the page has one node per `@id`. When a node with an identifier is nested in another one and also exists at
the top of the page, the nested copy becomes a reference:

- the page no longer repeats the same organization in every node, which is the purpose;
- what only the nested copy said is moved to the node at the top. If the publisher inside an article has an `email` and
  the organization you added does not, the organization on the page gets the e-mail;
- where the two say different things, the node at the top wins and the value of the nested copy is lost. With several
  nested copies, the first one that has a property gives it. Lists are not joined.

## Merchant listing rules do not travel

`product()->merchantListing()` changes what `validate()` does on that recipe. If you put the product in a `Graph` and
validate the graph, it is judged as a product snippet. Ask for the profile there: `validate('merchant-listing')`.

## Prefixed names are not interpreted

JSON-LD allows `schema:name` or `https://schema.org/name` as the name of a property. The validator reads them as unknown
properties and says so with the `prefixed_property` notice. A `@context` other than schema.org is not interpreted.

## Reading pages

- Up to 10 MB of HTML or JSON.
- Up to 50,000 values in all the JSON-LD of the page.
- The page is not executed. Structured data added by JavaScript in the browser is not in the HTML and is not seen.
- UTF-8 and Windows-1252 always work. Other charsets need `ext-iconv`.
- The HTML is scanned for script elements, not fully parsed. In rare broken markup, a browser may see something
  different.

## Laravel validation modes

`log` and `throw` are about the rules. A value that cannot be printed, such as an object without a text form, is an
error of your code and throws in any mode, even `off`.

## Not every guideline is a rule

Some of Google's requirements cannot be checked by looking at the data: image proportions, content visible on the page,
who may use a format. The recipe pages mention the important ones.
