<?php
namespace Deployer;

require 'recipe/symfony.php';

// Config
set('repository', 'git@github.com:hgabka/alizee.git');

add('shared_files', [
    '.env.local'
]);
add('shared_dirs', [
    'var/log',
    'var/sessions',
    'public/uploads',
    'data/media',
]);
add('writable_dirs', [
    'var',
    'var/cache',
    'var/log',
    'var/sessions',
    'public/uploads',
    'data/media',
]);

// Hosts

// QA: the Hetzner server, alizee.harmatgabor.eu (www. redirects to it), PHP 8.5.
host('hetzner')
    ->setHostname('65.21.49.162')
    ->set('stage', 'develop')
    ->set('branch', 'develop')
    ->set('remote_user', 'hgabka')
    ->set('deploy_path', '/var/www/alizee')
    ->set('port', '1922')
    ->set('identity_file', '.deployer/alvo_id_rsa')
    ->set('composer_options', '--verbose --no-progress --no-interaction --optimize-autoloader')
    ->set('keep_releases', 5)
    ->setLabels([
        'type' => 'web',
        'env' => 'dev',
    ]);

// TODO: fill in the real server details before the first live deploy (run by the release workflow).
host('alizee.hu')
    ->setHostname('TODO')
    ->set('stage', 'prod')
    ->set('branch', 'main')
    ->set('remote_user', 'hgabka')
    ->set('deploy_path', '/var/www/alizee')
    ->set('port', 'TODO')
    ->set('identity_file', '.deployer/alvo_id_rsa')
    ->set('composer_options', '--verbose --no-progress --no-interaction --optimize-autoloader --no-scripts')
    ->set('keep_releases', 2)
    ->setLabels([
        'type' => 'web',
        'env' => 'prod',
    ]);

// Tasks

task('deploy:set-php', function () {
    run('sudo update-alternatives --set php /usr/bin/php8.5');
})->select('env=dev');

task('deploy:assets', function () {
    run('source ~/.nvm/nvm.sh && nvm use v24 && cd {{ release_path }} && yarn install --force && yarn prod');
});
after('deploy:vendors', 'deploy:assets');

// composer_options carries --no-scripts on a production host, so composer install does not run
// cache:clear/assets:install itself there: assets:install needs its own task, and
// deploy:cache:clear is the one of the symfony recipe (every warmer runs).
task('deploy:assets:install', function () {
    run('cd {{release_path}} && {{bin/console}} assets:install public {{console_options}}');
});
after('deploy:vendors', 'deploy:assets:install');

task('deploy:cache-reset', function () {
    run('{{bin/php}} -r \'opcache_reset();\'');
    run('{{bin/php}} -r \'apcu_clear_cache();\'');
});

task('deploy:restart', function () {
    run('sudo service apache2 reload');
});

task('deploy:restart-fpm', function () {
    run('sudo service php8.5-fpm reload');
})->select('env=dev');

task('deploy:clear:cache', function () {
    run('cachetool opcache:reset --fcgi=/run/php/php8.5-fpm.sock');
    run('cachetool apcu:cache:clear --fcgi=/run/php/php8.5-fpm.sock');
})->select('env=prod');

// Hooks

before('deploy:prepare', 'deploy:set-php');
before('deploy:publish', 'database:migrate');
after('deploy', 'deploy:cache-reset');
after('deploy:cache-reset', 'deploy:restart');
after('deploy:restart', 'deploy:restart-fpm');
after('deploy:failed', 'deploy:unlock');
