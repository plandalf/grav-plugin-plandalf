# Plandalf for Grav

![Plandalf mountain](logo.png)

Add a Buy button, place a Checkout inside a page or display a Deadline timer. Sellers need a [Plandalf account](https://plandalf.com). Checkouts are [Free for your first $2k in sales](https://plandalf.com/pricing).

## Install

Download `plandalf.zip` from the [latest release](https://github.com/plandalf/grav-plugin-plandalf/releases/latest) and unzip it into `user/plugins`, so you have `user/plugins/plandalf/plandalf.php`. Run `php bin/grav clearcache` from the Grav root. The plugin is enabled by default on Grav 1.7 and 2.x. Shortcode Core is optional.

Open Plandalf in the Admin plugin settings or copy `plandalf.yaml` to `user/config/plugins/plandalf.yaml` and edit the copy. Clear the Grav cache after manual changes.

* **Plandalf host** defaults to `admin.plandalf.dev`. Deadline timers need your shop's own host, such as `shop.plandalf.dev`. Use a single lowercase subdomain without a scheme, port or path.
* **Default Checkout mode** is `live`. Choose `test` for a trial. A button or inline Checkout can override this setting.
* **Load on every page** is off by default.

## Add to Markdown

Replace the example slugs with your own. Put each shortcode in its own paragraph with a blank line on either side.

```markdown
[plandalf-checkout slug="course" label="Join the course" class="button" frame="modal" mode="test"]

[plandalf-embed slug="course" mode="test"]

[plandalf-timer slug="launch" frame="inline"]
```

The Buy button defaults to “Buy now” and the class `button`. Set `class` to your theme's button classes. Choose `modal` (default), `slideout`, `bottom` or `fullscreen` for the frame. Optional `size` passes a size to the script. Use `timer="launch"` to associate the button with a Deadline timer. Timer frames are `inline` (default), `bar` and `banner`.

## Add to a Twig theme

Pass the slug first, then an optional map with the same settings.

```twig
{{ plandalf_checkout('course', {label: 'Join the course', mode: 'test'}) }}
{{ plandalf_embed('course', {mode: 'test'}) }}
{{ plandalf_timer('launch', {frame: 'bar'}) }}
```

## External script

The visitor's browser loads `https://<host>/js/plandalf-sdk.js` asynchronously once on HTML pages with a Plandalf element, or on every public HTML page if you enable sitewide loading. If your site restricts script sources, allow the configured HTTPS origin in your content security policy. The plugin leaves that policy in place. It makes no server requests to Plandalf and stores no account data or API keys.

The setup guide with screenshots is at [plandalf.com/docs/websites/grav](https://plandalf.com/docs/websites/grav).

## Test before you sell

Test needs your site's address in Plandalf under **Settings → Advanced → Test domains**, and a Stripe test account. Without both, buyers get a live checkout even when the mode is Test. Look for the yellow **Test mode** strip before you pay with a test card. See [Test mode](https://plandalf.com/docs/get-started/test-mode).

## Development

Run `php tests/run.php`.

[MIT licence](LICENSE)
