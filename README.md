# Dolibarr Hide Login Version

Hide the Dolibarr version on the login page, including:

- visible version strings on the login screen
- version strings inside HTML attributes
- asset query parameters such as `?version=22.0.4`

This solution was designed for shared hosting / cPanel environments and avoids modifying the Dolibarr core directly.

## How it works

The solution has two parts:

1. **IoLogin custom module**
   - overrides the Dolibarr login template
   - removes visible version output from the login page

2. **PHP auto_prepend_file filter**
   - intercepts the final HTML output
   - rewrites `?version=...` into an opaque token
   - removes remaining visible `Dolibarr x.y.z` strings on the login page (in the head and form)

## Why use this approach

- no direct core modifications in Dolibarr
- upgrade resistance
- suitable for shared hosting
- works well with cPanel + MultiPHP INI Editor

## Tested environment

- Dolibarr 22.0.4
- shared hosting with cPanel / MultiPHP INI Editor
- login page served from the main Dolibarr `index.php`

## Repository structure

```text
/custom/iologin/
├── core/
│   ├── modules/
│   │   └── modIoLogin.class.php
│   └── tpl/
│       └── login.tpl.php

prepend_hide_dol_version.php
```

## Installation
### 0. Create your own private string

Do **not** publish your production secret in a public repository.

In `prepend_hide_dol_version.php`, replace:

```php
const IO_SECRET_SALT = 'CHANGE_ME_TO_A_LONG_RANDOM_SECRET';
```

with your own private long random string.

### 1. Copy the PHP prepend file

Copy:

`prepend_hide_dol_version.php`

to your Dolibarr web root, for example:

`/home/USERNAME/erp.example.com/prepend_hide_dol_version.php`
### 2. Copy the custom module

Copy the entire `iologin` folder into:

`/home/USERNAME/erp.example.com/custom/`

So you get:

`/home/USERNAME/erp.example.com/custom/iologin/`
3. Activate the module in Dolibarr

Log in to Dolibarr and enable the custom module:

`Settings > Modules/Applications > Other > IoLogin`
4. Enable auto_prepend_file in cPanel

Open:

`cPanel > MultiPHP INI Editor > Editor Mode`

Select the domain used by your Dolibarr instance and add:

```ini
auto_prepend_file="/home/USERNAME/erp.example.com/prepend_hide_dol_version.php"
```

Save the changes.

### Important security note

Do **not** publish your production secret in a public repository.

Ensure that you replaced in `prepend_hide_dol_version.php`:

```php
const IO_SECRET_SALT = 'CHANGE_ME_TO_A_LONG_RANDOM_SECRET';
```

with your own private long random string.

## What gets hidden

This project is intended to hide the Dolibarr version from the login page source, including:
- login title text
- HTML title attributes on the login page
- visible `Dolibarr x.y.z` strings
- asset query parameters like `?version=22.0.4`

## Notes

- The HTML rewrite runs only on the actual login page.
- After login, the filter does not modify normal authenticated pages.
- If your domain path is different, adjust the `auto_prepend_file` path accordingly.

## Upgrade notes

After a Dolibarr update:
- keep the custom module enabled
- verify that the login template override still matches the current Dolibarr login template
- keep your prepend script in place
- no core Dolibarr files need to be edited

## Disclaimer

This project is intended to reduce version exposure on the login page.
It is not a replacement for proper server hardening, timely updates, strong passwords, 2FA, WAF rules, or other security measures.

---

If my work has been useful to you, do not hesitate to offer me a strawberry milk

[!["Buy Me A Coffee"](https://www.buymeacoffee.com/assets/img/custom_images/orange_img.png)](https://www.buymeacoffee.com/ionutojica)
