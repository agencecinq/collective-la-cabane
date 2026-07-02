// import '@agencecinq/drawer';
// import '@agencecinq/modal';
import '@agencecinq/disclosure-button';

import { load } from 'piecesjs';

// load('cinq-accordion-group', () => import('./components/AccordionGroup.ts'));
// load('cinq-marquee', () => import('./components/Marquee.ts'));
// load('cinq-media-text-reveal', () => import('./components/MediaTextReveal.ts'));
// load('cinq-slideshow', () => import('./components/Slideshow.ts'));
load('cinq-load-more-posts', () => import('./components/LoadMorePosts.ts'));

// The object cinq is defined in includes/Setup/Enqueue.php and localized to app.js
// It provideds useful information such as the text domain, template_directory_uri, base_url, etc.
// It's usefull when you have to pass PHP variables to JavaScript.
console.log(`Hello ${cinq.text_domain}!`);
