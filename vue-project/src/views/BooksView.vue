<template>
  <div>
    <h1>Lista de Libros</h1>

    <div v-if="loading">Cargando libros...</div>

    <div v-else>
      <div 
        v-for="book in books" 
        :key="book.id"
        style="border:1px solid #ccc; padding:15px; margin-bottom:15px; border-radius:8px;"
      >
        <h3>{{ book.title }}</h3>

        <p><strong>Autor:</strong> {{ book.author }}</p>
        <p><strong>Año:</strong> {{ book.published_year }}</p>

        <p>
          <strong>⭐ Rating promedio:</strong>
          {{ book.average_rating ?? 0 }}
        </p>

        <p>
          <strong>Total Reviews:</strong>
          {{ book.reviewsCount ?? 0 }}
        </p>

        <router-link :to="`/books/${book.id}`">
          Ver detalle
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const books = ref([])
const loading = ref(true)

onMounted(async () => {
  try {
    const response = await fetch('http://localhost:8000/api/books')
    books.value = await response.json()
  } catch (error) {
    console.error('Error cargando libros:', error)
  } finally {
    loading.value = false
  }
})
</script>