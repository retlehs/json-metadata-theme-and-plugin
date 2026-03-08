# JSON Metadata Demo Theme + Plugin

This repo is a minimal demo for WordPress JSON-based metadata as proposed in:

- Trac ticket: https://core.trac.wordpress.org/ticket/24152
- Core PR: https://github.com/WordPress/wordpress-develop/pull/11200
- Background post: https://roots.io/wordpress-file-headers-have-overstayed-their-welcome/

## This repo demonstrates

- A plugin using `plugin.json` metadata with `mainFile` (no `{plugin-dir}.php` required).
- A block theme using `theme.json` `metadata` (no `style.css` required).

```text
wp-content/
├── plugins/
│   └── json-demo-plugin/
│       ├── bootstrap.php
│       └── plugin.json
└── themes/
    └── json-demo-theme/
        ├── parts/
        │   ├── footer.html
        │   └── header.html
        ├── templates/
        │   └── index.html
        ├── theme.json
        └── functions.php
```

## Testing

### 1. Clone [the PR branch](https://github.com/WordPress/wordpress-develop/pull/11200) of `wordpress-develop`

```bash
git clone --branch trac-24152-json-metadata-for-themes-and-plugins https://github.com/retlehs/wordpress-develop.git
cd wordpress-develop
```

### 2. Start local WordPress

```bash
npm install
npm run env:start
npm run env:install
```

### 3. Open wp-admin

- Frontend: `http://localhost:8889/`
- Admin: `http://localhost:8889/wp-admin/`
- Login: `admin` / `password`

### 4. Install and activate demo artifacts

From this demo repo, either:

- Copy directories directly into your local `wordpress-develop` install:
  - Plugin: `wp-content/plugins/json-demo-plugin`
  - Theme: `wp-content/themes/json-demo-theme`
- Or create zip files for each and upload them via wp-admin:
  - Plugins > Add New Plugin > Upload Plugin
  - Appearance > Themes > Add New Theme > Upload Theme

Then activate both and verify metadata is read from JSON files.

You should see an admin notice labeled **JSON Metadata Demo** showing resolved theme and plugin metadata.

## Screenshots

| Plugin Metadata | Theme Metadata | Theme Front End |
| --- | --- | --- |
| ![JSON metadata plugin](https://cdn.roots.io/app/uploads/json-metadata-plugin.png) | ![JSON metadata theme](https://cdn.roots.io/app/uploads/json-metadata-theme.png) | ![JSON metadata theme front end](https://cdn.roots.io/app/uploads/json-metadata-theme-front-end.png) |
