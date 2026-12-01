import { createApp } from 'vue'
import HomePage from '../pages/HomePage.vue'

const appElement = document.querySelector('#app')

if (appElement) {
    createApp(HomePage).mount(appElement)
}
