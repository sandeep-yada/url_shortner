# Used
Laravel 12
Mysql

# clone
git clode git@github.com:sandeep-yada/url_shortner.git

# create .env file with existing .env.example
copy .env.example .env

## create vender file
composer install

# generate app key
php artisan key:generate

### create database if using linux
create database shortUrl

#### create tables
php artisan migrate

##### seed supar admin
php artisan db:seed

###### can use optimize for cached and clear cache
php artisan optimize:clear
php artisan optimize

# run
php artisan serve

## super admin and password by seeder
email:-      superadmin@gmail.com
password:-   superadmin




