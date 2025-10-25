import { createRouter, createWebHistory } from 'vue-router'
import Home from './components/Home.vue'
import Posts from './components/Posts.vue'

const routes = [
  { path: '/', component: Home },
  { path: '/posts', component: Posts }
]

export default createRouter({
  history: createWebHistory(),
  routes
})