<template>
  <form @submit.prevent="submit">
    <div>
      <label>Rating:</label>
      <input type="number" v-model="rating" min="1" max="5" required />
    </div>

    <div>
      <label>Comentario:</label>
      <textarea v-model="comment" required></textarea>
    </div>

    <button type="submit" :disabled="submitting">
      {{ submitting ? 'Guardando...' : 'Enviar' }}
    </button>
  </form>
</template>

<script setup>
import { ref } from 'vue'

const emit = defineEmits(['submit'])

const rating = ref('')
const comment = ref('')
const submitting = ref(false)

const submit = async () => {
  submitting.value = true

  await emit('submit', {
    rating: Number(rating.value),
    comment: comment.value
  })

  rating.value = ''
  comment.value = ''
  submitting.value = false
}
</script>