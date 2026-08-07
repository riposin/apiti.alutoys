# README

## CONTENTS OF THIS FILE

* Introduction
* Requirements
* Installation
* Configuration

## INTRODUCTION

This a collection of internal tools used by the I.T. area.

## REQUIREMENTS

* PHP web server 8.4 that complies with the requirements of CodeIgniter v4.7.4
* Composer
* Git
* An empty folder

## Installation

* Clone the repo
```
$ git clone https://github.com/riposin/apiti.alutoys .
```
* Clear the repo to download CI framework and dependencies
```
$ rm -r *
```
**Note:** The .git directory and .gitignore file must remains otherwise clone again and when removing prevent those ones be deleted.

* Using Composer, download the production CodeIgniter version 4.7.4
```
$ php composer.phar create-project codeigniter4/appstarter:4.7.4 ci --no-dev
```
* Install JWT dependency
```
$ cd ci
$ php composer.phar require firebase/php-jwt=7.1.0 --no-update
$ php composer.phar update firebase/php-jwt=7.1.0 --no-dev
```
* Move all the content of ci folder to the repo root and delete ci.
```
$ mv * ../
$ rm .gitignore
$ cd ..
$ rmdir ci
```
* Update the repo
```
$ git fetch --all
$ git reset --hard origin/main
```
If a message similar as follows appears
```
Fatal: detected dubious ownership in repository when "git fetch --all"
```
Apply as the message says (like the following) and repeat the previous commands.
```
$ git config --global --add safe.directory /var/www/path/to/folder/web
```
Now the app can be accesed going to public folder e.g.
```
https://mysite.net/public
```
depending of the entry point of the base url.

## Configuration
* Optionally set the web-app entry-point i.e. the apache DocumentRoot points to public folder.



