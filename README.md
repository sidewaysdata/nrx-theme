# NorCal RallyCross theme

The WordPress theme for [norcalrallycross.com](https://norcalrallycross.com).

This repo is public. Never commit passwords, keys or personal information. Deleting them later does not
remove them from the history.

## What to change where

| Change | Where |
| --- | --- |
| Page text, photos, page backgrounds | WordPress: [log in](https://norcalrallycross.com/wp-admin/) and edit the page |
| Menu, social links, footer text | WordPress, by an administrator |
| Colors, fonts, spacing, layout | This repo, mostly `nrx/assets/css/main.css` |
| Header, footer, page templates, shortcodes | This repo, the PHP files in `nrx/` |

Only the `nrx/` folder is deployed.

## Making a change

1. Create a branch and make the change.
2. Open a pull request into `main`. The `lint` check looks for PHP syntax errors.
3. Once the pull request is approved, merge it. It goes live within a few minutes.

If the site does not load properly after a deploy, the previous theme is restored automatically. The deploy only
checks that pages load, not how they look, so look at the site after merging.

To undo a change, open its pull request on GitHub, click **Revert**, and merge the new pull request.

## Trying it on your computer

With [Docker](https://docs.docker.com/get-started/get-docker/) installed:

```
docker compose up -d
```

Open http://localhost:8089, go through the WordPress setup, then activate **NorCal RallyCross** under
Appearance > Themes. Changes to the files in `nrx/` show up when you reload the page.

It starts as an empty site. To see something realistic, make a page, copy text over from the real site, and give it a
Featured Image.

`docker compose down` stops it. `docker compose down -v` also deletes the local site's content.

## Theme features

**Page background.** A page's Featured Image is shown behind the whole page. The `nrx_bg_tint` custom field sets the
wash over it: `white` (default), `light-blue`, `blue` or `none`.

**Events list.** `[sideways_events organizer_ids="21,22,100"]` shows events from SidewaysData. Every attribute is passed
to the embed as a `data-*` option.

**Map.** `[nrx_map lat="38.60" lng="-121.16" zoom="12" label="Prairie City SVRA"]` shows a map with a directions link.
