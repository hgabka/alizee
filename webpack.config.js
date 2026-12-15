const Encore = require('@symfony/webpack-encore');
var webpack = require('webpack');
var path = require('path');
const UglifyJsPlugin = require('uglifyjs-webpack-plugin');
const Dotenv = require('dotenv-webpack');

var assetsPath = path.resolve('assets');
var outputPath = path.resolve('public/build');

// Manually configure the runtime environment if not already configured yet by the "encore" command.
// It's useful when you use tools that rely on webpack.config.js file.
if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
// directory where compiled assets will be stored
.setOutputPath(outputPath)
// public path used by the web server to access the output path
.setPublicPath('/build')
// only needed for CDN's or sub-directory deploy
//.setManifestKeyPrefix('build/')
.enableSassLoader()
.addPlugin(new webpack.ContextReplacementPlugin(/^\.\/locale$/, context => {
    if (!/\/moment\//.test(context.context)) return

    Object.assign(context, {
        regExp: /^\.\/\w+/,
        request: '../locale', // resolved relatively
    })
}))
.addPlugin(new webpack.ProvidePlugin({}))
.addPlugin(new Dotenv({
    path: './.env.local',
    ignoreStub: true,
}))
.autoProvideVariables({
    $: 'jquery',
    jQuery: 'jquery',
    'window.jQuery': 'jquery',
})
.configureBabel(function(babelConfig) {
    // add additional presets
    babelConfig.presets.push('@babel/preset-flow');
})
.enableSourceMaps(!Encore.isProduction())

// empty the outputPath dir before each build
.cleanupOutputBeforeBuild()

/*
 * ENTRY CONFIG
 *
 * Each entry will result in one JavaScript file (e.g. app.js)
 * and one CSS file (e.g. app.css) if your JavaScript imports CSS.
 */
.addEntry('js/main', './assets/js/main.js')
.addEntry('js/admin', './assets/js/admin/admin.js')
.addEntry('js/admin_login', './assets/js/admin_login.js')
.addEntry('js/content', './assets/js/content.js')
.addEntry('js/home', './assets/js/home.js')

.enableBabelTypeScriptPreset()
.enableSingleRuntimeChunk()
.splitEntryChunks()

    // enables the Symfony UX Stimulus bridge (used in assets/bootstrap.js)
    .enableStimulusBridge('./assets/controllers.json')
// create hashed filenames (e.g. app.abc123.css)
.enableVersioning(true)

// show OS notifications when builds finish/fail
.enableBuildNotifications()
.enablePostCssLoader()
.configureCssMinimizerPlugin((options) => {
    options.minimizerOptions = {
        preset: ['default', { discardComments: { removeAll: true }, zindex: false }],
    };
})
.configureTerserPlugin((options) => {
    options.terserOptions = {
        output: { comments: false },
    };
    options.extractComments = false;
})

.copyFiles([
    {
        from: path.join(assetsPath, 'images'),
        to: 'images/[path][name].[hash:8].[ext]'
    },
    {
        from: path.join(assetsPath, 'fonts'),
        to: 'fonts/[path][name].[hash:8].[ext]'
    }
])
;

let config = Encore.getWebpackConfig();

//config.optimization.minimizer = [new UglifyJsPlugin()];
// export the final configuration
module.exports = config;
