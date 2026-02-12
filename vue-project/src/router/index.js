import { createRouter, createWebHistory } from 'vue-router'
import BooksView from '../views/BooksView.vue'
import BookDetailView from '../views/BookDetailView.vue'

const routes = [
  {
    path: '/',
    name: 'books',
    component: BooksView
  },
  {
    path: '/books/:id',
    name: 'book-detail',
    component: BookDetailView,
    props: true
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router