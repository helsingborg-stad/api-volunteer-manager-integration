const dotenv = require('dotenv')
const path = require('path')
const { WebpackManifestPlugin } = require('webpack-manifest-plugin')
const WebpackNotifierPlugin = require('webpack-notifier')
const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const RemoveEmptyScripts = require('webpack-remove-empty-scripts')
const autoprefixer = require('autoprefixer')
const isProduction = process.env.NODE_ENV === 'production'
dotenv.config()

module.exports = {
  mode: isProduction ? 'production' : 'development',
  /**
   * Add your entry files here
   */
  entry: {
    'js/volunteer-form': './source/js/module/VolunteerForm/index.tsx',
    'js/assignment-form': './source/js/module/AssignmentForm/index.tsx',
    'js/sign-up': './source/js/module/SignUpForm/index.tsx',
    'css/api-volunteer-manager-integration': './source/sass/api-volunteer-manager-integration.scss',
  },

  /**
   * Output settings
   */
  output: {
    filename: '[name].[contenthash].js',
    path: path.resolve(__dirname, 'dist'),
    publicPath: '',
    clean: true,
  },
  /**
   * Define external dependencies here
   */
  externals: {},
  module: {
    rules: [
      /**
       * Styles
       */
      {
        test: /\.(sa|sc|c)ss$/,
        use: [
          MiniCssExtractPlugin.loader,
          {
            loader: 'css-loader',
            options: {
              importLoaders: 3, // 0 => no loaders (default); 1 => postcss-loader; 2 => sass-loader
            },
          },
          {
            loader: 'postcss-loader',
            options: {
              postcssOptions: {
                plugins: [autoprefixer],
              },
            },
          },
          {
            loader: 'sass-loader',
            // sass-loader outputs compressed CSS in production mode
            options: {},
          },
        ],
      },
      {
        exclude: /node_modules\/(?!(@helsingborg-stad\/municipio-react-ui\/src)\/).*/,
        test: /\.tsx?$/,
        use: [
          {
            loader: 'babel-loader',
          },
          {
            loader: 'ts-loader',
            options: { allowTsInNodeModules: true },
          },
        ],
      },
    ],
  },
  resolve: {
    extensions: ['.tsx', '.ts', '.js'],
  },
  plugins: [
    /**
     * Fix CSS entry chunks generating js file
     */
    new RemoveEmptyScripts(),

    /**
     * Output CSS files
     */
    new MiniCssExtractPlugin({
      filename: '[name].[contenthash].css',
    }),

    /**
     * Output manifest.json for cache busting
     */
    new WebpackManifestPlugin({
      // Don't include source maps
      filter: (file) => !file.path.match(/\.(map)$/),
      // Custom mapping of manifest item goes here
      map: function (file) {
        // Fix incorrect key for fonts
        if (file.isAsset && file.isModuleAsset && file.path.match(/\.(woff|woff2|eot|ttf|otf)$/)) {
          const pathParts = file.path.split('.')
          const nameParts = file.name.split('.')

          // Compare extensions
          if (pathParts[pathParts.length - 1] !== nameParts[nameParts.length - 1]) {
            file.name = pathParts[0].concat('.', pathParts[pathParts.length - 1])
          }
        }

        return file
      },
    }),

    /**
     * Enable build OS notifications (when using watch command)
     */
    new WebpackNotifierPlugin({ alwaysNotify: true, skipFirstNotification: true }),
  ],
  devtool: 'source-map',
  stats: { children: false },
}
