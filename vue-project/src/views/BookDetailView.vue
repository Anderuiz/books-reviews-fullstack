<template>
  <div class="container">

    <div v-if="loading" class="loading">
      Cargando libro...
    </div>

    <div v-else-if="book">

      <h1>{{ book.title }}</h1>

      <div class="book-info">
        <p><strong>Autor:</strong> {{ book.author }}</p>
        <p><strong>Año:</strong> {{ book.published_year }}</p>
        <p><strong>Promedio:</strong> {{ book.average_rating ?? 'Sin reviews' }}</p>
        <p><strong>Total reviews:</strong> {{ book.reviewsCount }}</p>
      </div>

      <hr />

      <h2>Reviews</h2>

      <div v-if="reviews.length === 0" class="empty">
        No hay reviews aún
      </div>

      <div
        v-for="review in sortedReviews"
        :key="review.id"
        class="review-card"
      >
        <div class="stars">
          <span v-for="n in 5" :key="n">
            {{ n <= review.rating ? '⭐' : '☆' }}
          </span>
        </div>

        <p>{{ review.comment }}</p>
        <small>{{ review.createdAt }}</small>

        <button
          class="delete-btn"
          @click="deleteReview(review.id)"
          :disabled="deletingId === review.id"
        >
          {{ deletingId === review.id ? 'Eliminando...' : 'Eliminar' }}
        </button>
      </div>

      <hr />

      <h2>Agregar Review</h2>

      <form class="review-form" @submit.prevent="submitReview">
        <div>
          <label>Rating:</label>
          <input
            type="number"
            v-model="newReview.rating"
            min="1"
            max="5"
            required
          />
        </div>

        <div>
          <label>Comentario:</label>
          <textarea v-model="newReview.comment" required></textarea>
        </div>

        <button type="submit" :disabled="submitting">
          {{ submitting ? 'Guardando...' : 'Enviar' }}
        </button>
      </form>

      <p v-if="successMessage" class="success">
        {{ successMessage }}
      </p>

      <p v-if="errorMessage" class="error">
        {{ errorMessage }}
      </p>

    </div>

    <div v-else>
      Libro no encontrado
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const book = ref(null)
const reviews = ref([])
const loading = ref(true)

const successMessage = ref('')
const errorMessage = ref('')
const submitting = ref(false)
const deletingId = ref(null)

const newReview = ref({
  rating: '',
  comment: ''
})

const API_URL = 'http://localhost:8000/api'

const sortedReviews = computed(() => {
  return [...reviews.value].sort(
    (a, b) => new Date(b.createdAt) - new Date(a.createdAt)
  )
})

const loadData = async () => {
  loading.value = true
  errorMessage.value = ''

  try {
    const bookResponse = await fetch(
      `${API_URL}/books/${route.params.id}`
    )

    if (!bookResponse.ok) {
      throw new Error('Libro no encontrado')
    }

    book.value = await bookResponse.json()

    const reviewResponse = await fetch(
      `${API_URL}/books/${route.params.id}/reviews`
    )

    reviews.value = await reviewResponse.json()

  } catch (error) {
    console.error(error)
    errorMessage.value = 'Error cargando información'
  } finally {
    loading.value = false
  }
}

const submitReview = async () => {
  successMessage.value = ''
  errorMessage.value = ''
  submitting.value = true

  try {
    const response = await fetch(
      `${API_URL}/books/${route.params.id}/reviews`,
      {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          rating: Number(newReview.value.rating),
          comment: newReview.value.comment.trim()
        })
      }
    )

    if (!response.ok) {
      throw new Error()
    }

    successMessage.value = 'Review creada correctamente'

    newReview.value.rating = ''
    newReview.value.comment = ''

    await loadData()

  } catch {
    errorMessage.value = 'Ocurrió un error al crear la review'
  } finally {
    submitting.value = false
  }
}

const deleteReview = async (reviewId) => {
  if (!confirm('¿Seguro que deseas eliminar esta review?')) return

  deletingId.value = reviewId
  successMessage.value = ''
  errorMessage.value = ''

  try {
    const response = await fetch(
      `${API_URL}/reviews/${reviewId}`,
      { method: 'DELETE' }
    )

    if (!response.ok) {
      throw new Error()
    }

    successMessage.value = 'Review eliminada correctamente'
    await loadData()

  } catch {
    errorMessage.value = 'Error eliminando review'
  } finally {
    deletingId.value = null
  }
}

onMounted(loadData)
const handleFocus = () => {
  loadData()
}

onMounted(() => {
  window.addEventListener('focus', handleFocus)
})

onUnmounted(() => {
  window.removeEventListener('focus', handleFocus)
})
</script>

<style scoped>
.container {
  max-width: 700px;
  margin: 40px auto;
  font-family: Arial, sans-serif;
}

.book-info p {
  margin: 4px 0;
}

.review-card {
  border: 1px solid #ddd;
  padding: 15px;
  margin-bottom: 12px;
  border-radius: 6px;
}

.stars {
  margin-bottom: 6px;
  font-size: 18px;
}

.review-form div {
  margin-bottom: 10px;
}

.review-form input,
.review-form textarea {
  width: 100%;
  padding: 6px;
}

button {
  padding: 6px 12px;
  cursor: pointer;
}

.delete-btn {
  margin-top: 10px;
  background: #e74c3c;
  color: white;
  border: none;
  border-radius: 4px;
}

.success {
  color: green;
  margin-top: 10px;
}

.error {
  color: red;
  margin-top: 10px;
}

.loading {
  text-align: center;
  font-weight: bold;
}

.empty {
  margin-bottom: 10px;
  font-style: italic;
}
</style>