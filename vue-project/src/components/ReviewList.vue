<template>
  <div>
    <div v-if="reviews.length === 0">
      No hay reviews aún
    </div>

    <div
      v-for="review in reviews"
      :key="review.id"
      class="review-card"
    >
      <div>
        <span v-for="n in 5" :key="n">
          {{ n <= review.rating ? '⭐' : '☆' }}
        </span>
      </div>

      <p>{{ review.comment }}</p>
      <small>{{ review.createdAt }}</small>

      <button 
        @click="$emit('delete', review.id)"
        :disabled="deletingId === review.id"
        class="delete-btn"
      >
        {{ deletingId === review.id ? 'Eliminando...' : 'Eliminar' }}
      </button>
    </div>
  </div>
</template>

<script setup>
defineProps({
  reviews: Array,
  deletingId: Number
})
</script>

<style scoped>
.review-card {
  border: 1px solid #ccc;
  padding: 10px;
  margin-bottom: 10px;
}

.delete-btn {
  margin-top: 8px;
  background: #e74c3c;
  color: white;
  border: none;
  padding: 5px 10px;
  cursor: pointer;
}
</style>