# EZ Adminer

EZ Adminer adds the Adminer database interface to Arrocy EZ Dashboard.

## Requirement

Install and configure [Arrocy EZ Dashboard](https://github.com/arrocy/ez-dashboard) first. This plugin is an extension of the dashboard and cannot be installed by itself.

## Installation

No need to clone this repository. Install the plugin with Composer.

Run these commands from the EZ Dashboard project root. Add the GitHub repository before requiring the package:

```sh
composer config repositories.ez-adminer vcs https://github.com/arrocy/ez-adminer
composer require arrocy/ez-adminer:dev-main
```

## Set the Adminer password

After installation, open **Settings** from the main menu and add new setting with the key `adminer_password`. The dashboard automatically creates `adminer_password_hashed` and `adminer_password_plain`.

Use the `adminer_password_plain` value to login to adminer. You can edit `adminer_password_plain` value if you want to use your own password.

Open **Adminers** from the administration menu. Choose `SQLite`, leave username empty, fill password use the plain password stored as `adminer_password_plain`.

Access to the Adminer page requires administrator privileges.