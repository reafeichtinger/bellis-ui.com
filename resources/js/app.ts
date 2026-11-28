import '@fontsource-variable/outfit';
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import { registerLazyAlpineComponents } from './alpine/loader';

import Ripple from 'alpinejs-ripple';
import 'alpinejs-ripple/dist/ripple.css'; // Optional css import via js

Alpine.plugin(Ripple)

registerLazyAlpineComponents(Alpine);

import docsearch from '@docsearch/js/docsearch';
window.docsearch = docsearch;

Livewire.start();