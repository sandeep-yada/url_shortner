# Used
Laravel 12
Mysql

# clone
git clode git@github.com:sandeep-yada/url_shortner.git

# create .env file with existing .env.example
cp .env.example .env

# generate app key
php artisan key:generate

## create vender file
composer install

### create database
create database shortUrl

#### create tables
php artisan migrate

##### seed supar admin
php artisan db:seed

###### can use optimize for cached and clear cache
php artisan optimize:clear
php artisan optimize
