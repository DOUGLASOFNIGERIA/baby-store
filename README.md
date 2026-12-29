# Little Sprout baby-care storefront

This repository contains a static storefront demo and an installable WordPress
theme.

- `public/` is the static site deployed on Vercel. Its cart and newsletter form
  are demos; it does not process orders or collect email addresses.
- `baby-blossom/` is the Little Sprout WordPress theme. Install it on a
  PHP-capable WordPress host. The host should provide the MySQL database.
  WooCommerce can provide product management, cart, and checkout.

The Vercel project should use `public/` as its root directory. Do not deploy
the WordPress PHP theme to Vercel.
