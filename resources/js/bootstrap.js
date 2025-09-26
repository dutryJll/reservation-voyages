import axios from 'axios';
import { router } from '@inertiajs/vue3';

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

export { axios, router };
