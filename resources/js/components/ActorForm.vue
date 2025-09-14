<script setup>
import { ref } from 'vue';
import axios from 'axios';

const email = ref('');
const description = ref('');
const errors = ref({});

async function submit() {
  errors.value = {};

  try {
    await axios.post('/api/actors', { email: email.value, description: description.value });
    window.location.reload();
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors;
    } else {
      alert('Server error');
      console.error(e);
    }
  }
}
</script>
<template>
  <form @submit.prevent="submit" class="mb-4">
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input v-model="email" class="form-control" type="email" />
      <small class="text-danger" v-if="errors.email">{{ errors.email[0] }}</small>
    </div>

    <div class="mb-3">
      <label class="form-label">Actor description</label>
      <textarea v-model="description" class="form-control" rows="4" />
      <div class="form-text">
        Please enter your first name and last name, and also provide your address.
      </div>
      <small class="text-danger" v-if="errors.description">
        {{ errors.description[0] }}
      </small>
    </div>

    <button class="btn btn-primary">Submit</button>
  </form>
</template>