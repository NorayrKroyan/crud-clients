import { createApp } from 'vue'
import App from './App.vue'
import router from './router/router.js'

import './styles/base.css'
import './styles/table.css'
import './styles/modal.css'

// vue-select styles (required)
import 'vue-select/dist/vue-select.css'

createApp(App).use(router).mount('#app')
