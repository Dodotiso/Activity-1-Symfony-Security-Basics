import './bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import 'assets/styles/app.css';
import 'assets/styles/dashboard.css';
import 'assets/styles/style.css';
import 'public/css/goods.css';
{{ importmap('app') }}

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');
