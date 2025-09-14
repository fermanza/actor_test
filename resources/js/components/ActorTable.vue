<script setup lang="ts">
import { onMounted, ref } from 'vue';
import axios from 'axios';

interface Row {
  id: number;
  email: string;
  first_name: string;
  address: string;
  gender?: string;
  height?: string;
}

const rows = ref<Row[]>([]);

onMounted(async () => {
  const { data } = await axios.get('/api/actors');
  rows.value = data.actors ?? [];
});
</script>

<template>
  <h2 class="h5">Past submissions</h2>

  <table class="table table-striped mt-2" v-if="rows.length">
    <thead class="table-primary text-white">
      <tr>
        <th>Email</th>
        <th>First&nbsp;name</th>
        <th>Address</th>
        <th>Gender</th>
        <th>Height</th>
      </tr>
    </thead>

    <tbody class="table-group-divider">
      <tr v-for="r in rows" :key="r.id">
        <td class="text-dark">{{ r.email }}</td>
        <td class="text-dark">{{ r.first_name }}</td>
        <td class="text-dark">{{ r.address }}</td>
        <td class="text-dark">{{ r.gender ?? '—' }}</td>
        <td class="text-dark">{{ r.height ?? '—' }}</td>
      </tr>
    </tbody>
  </table>

  <p v-else class="text-muted">No submissions yet.</p>
</template>