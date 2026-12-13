import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

import checkoutForm from './components/checkout-form';
import productCustomizer from './components/product-customizer';

Alpine.plugin(collapse);
Alpine.data('checkoutForm', checkoutForm);
Alpine.data('productCustomizer', productCustomizer);

window.Alpine = Alpine;
Alpine.start();
