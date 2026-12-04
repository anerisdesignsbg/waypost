# Aneris Docsway product site

A landing page for Aneris Docsway at **https://anerisdesigns.co/aneris-docsway/**, on its own WordPress. The `aneris-docsway-site` plugin draws the whole page (hero, live search box, how it works, features, Pro, Free and Pro table, pricing with a yearly / lifetime switch, FAQ, contact form), so it looks the same with any theme. Every other address on that WordPress goes to the landing page.

## Work on it locally

| Command | What it does |
|---|---|
| `npm run site:start` | Starts the local copy at http://localhost:8892 (admin / password) |
| `npm run site:stop` | Stops it |
| `npm run site:zip` | Builds `dist/aneris-docsway-site-<version>.zip` |

The page is `aneris-docsway-site/templates/landing.php`, the styles `assets/site.css`, and the menu and price switch `assets/site.js`. Prices, Buy links, the WordPress.org and demo links and the launch offer are in `Docsway_Site::config()` in `includes/class-site.php`. The launch offer hides itself after its end date.

The contact form (`includes/class-contact.php`) emails messages to the site's admin email under **Settings, General**, with Reply-To set to the sender. To send them somewhere else, set `contact_email` in `Docsway_Site::config()`. Spam is kept out with a hidden field, a minimum time on the page and five messages an hour per visitor. The affiliate commission and terms link shown on the page are `affiliate_rate` and `affiliate_terms` in the same config.

The **Privacy and terms** page (`/privacy/`, `templates/privacy.php`) explains that Freemius is the merchant of record, what data the site and plugins collect, the licence terms and refunds. It is set as WordPress's privacy policy page. The contact address and "last updated" date on it are `privacy_email` and `privacy_updated` in `Docsway_Site::config()`; update the date whenever the text changes. Header and footer are shared through `templates/parts/`.

After uploading a new version of the plugin, opening any dashboard page runs the setup again, which adds anything the new version needs (such as the privacy page).

Images are copies of `marketing/website/screenshots/`. After retaking the screenshots, copy the ones used here into `aneris-docsway-site/assets/img/` again.

## Putting it live

### 1. Install WordPress in the folder

In cPanel, use Softaculous (or your host's WordPress installer):

1. Domain: `anerisdesigns.co`. Directory: `aneris-docsway`.
2. Site name: `Aneris Docsway`. Choose an admin username (not `admin`), a strong password and your email.
3. Install. The site is at https://anerisdesigns.co/aneris-docsway/ and its dashboard at https://anerisdesigns.co/aneris-docsway/wp-admin/.

It uses the main domain's SSL certificate, so nothing else needs setting up.

### 2. Install the plugin

1. **Plugins, Add New, Upload Plugin:** choose `aneris-docsway-site-<version>.zip`, press **Install Now**, then **Activate**.
2. That is all. Activating it creates the home page, sets it as the front page, sets the site title and icon, turns on plain page addresses and moves WordPress's sample post and page to the bin.
3. Open https://anerisdesigns.co/aneris-docsway/ to check it.

If something looks wrong, **Tools, Docsway site, Set up again** repeats the setup.

### 3. Check the contact form

Send yourself a test message from the form at the bottom of the page. If nothing arrives (check spam), the host is not sending WordPress email reliably: install **WP Mail SMTP** and connect it to your email account.

### 4. Optional

- **Settings, Discussion:** untick comments, as the site has none.
- **Settings, Reading:** leave "Discourage search engines" unticked so the page can be found.
- Any theme works; the default one is fine.

## Updating

Raise `Version` and `DOCSWAY_SITE_VERSION` in `aneris-docsway-site.php`, run `npm run site:zip`, then upload the new zip under **Plugins, Add New, Upload Plugin** and choose **Replace current with uploaded**.
