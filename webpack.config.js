const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );
const path = require('path');
const CopyPlugin = require('copy-webpack-plugin');
const ImageminPlugin = require('imagemin-webpack-plugin').default;
const ImageminMozjpeg = require('imagemin-mozjpeg');

module.exports = {
	...defaultConfig,
	module: {
		...defaultConfig.module,
		rules: [
			...defaultConfig.module.rules,
			{
                test: /\.(jpe?g|gif|png|svg)$/,
                type: 'asset/resource',
                generator: {
                    filename: 'images/[name][ext]',
                },
            },
		],
	},
    plugins: [
        ...defaultConfig.plugins,
        new CopyPlugin({
            patterns: [
                {
                from: `${path.resolve(__dirname, 'images')}`,
                to: `${path.resolve(__dirname, 'build')}/images/[name][ext]`
                }
            ]
        }),
        new ImageminPlugin({
            test: /\.(jpe?g|png|gif|svg)$/i,
            plugins: [
                ImageminMozjpeg({
                quality: 85,
                progressive: true,
                }),
            ],
            pngquant: {
                quality: '70-85',
            },
            gifsicle: {
                interlaced: false,
                optimizationLevel: 10,
                colors: 256,
            },
            svgo: {}
        })
    ]
};