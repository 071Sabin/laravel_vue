<script setup>
import { ref, onMounted, computed, reactive } from "vue";
import api from "./api/client";

const tasks = ref([]);
const loading = ref(false);
const error = ref(null);

const search = ref("");
const selectedPriority = ref("all");

async function fetchTasks() {
  loading.value = true;
  error.value = null;
  try {
    const response = await api.get("/tasks");
    tasks.value = response.data.data;
  } catch (err) {
    error.value = "failed to load data";
  } finally {
    loading.value = false;
  }
}

const filteredTasks = computed(() => {
  return tasks.value.filter((task) => {
    const matchesPriority = selectedPriority.value === "all" || task.priority === selectedPriority.value;
    const matchesSearch = task.title.toLowerCase().includes(search.value.trim().toLowerCase());
    return matchesPriority && matchesSearch;
  });
});

const completedCount = computed(() => {
  return tasks.value.filter((task) => {
    return task.status === "done";
  }).length;
});

function resetFilter() {
  search.value = "";
  selectedPriority.value = "all";
}

const form = reactive({
  'title': '',
  'status': 'todo',
  'priority': 'medium'
})

const submitting = ref(false)
const validationErrors = ref({})

async function createTask(){
  submitting.value = true
  validationErrors.value = {}
  try{
    const response = await api.post('/tasks', form);
    tasks.value.push(response.data.data)
    form.title = ''
    form.status = 'todo'
    form.priority = 'medium'
  }catch(err){
    if(err.response?.status === 422){
      validationErrors.value = err.response.data.errors
    }
  }finally{
    submitting.value = false
  }
}

async function deleteTask(id){
  await api.delete(`/tasks/${id}`)
  tasks.value = tasks.value.filter((task)=>task.id !== id);
}

onMounted(fetchTasks);
</script>

<template>
  <main>
    <h1>Task Tracker</h1>
    <button @click="fetchTasks">Refresh</button>

    <input v-model="search" type="text" placeholder="Search..." />
    <select v-model="selectedPriority">
      <option value="all">All</option>
      <option value="high">High</option>
      <option value="medium">Medium</option>
      <option value="low">Low</option>
    </select>
    <button v-if="selectedPriority !== 'all' || search !== ''" @click="resetFilter">
      reset filter
    </button>
    <p v-if="loading">Loading Tasks....</p>
    <p v-else-if="error">{{ error }}</p>
    <p v-else-if="filteredTasks.length === 0">No matching tasks found.</p>
    <ul v-else>
      <!-- <li v-for="task in tasks" :key="task.id">{{ task.title }} ({{ task.status }}) - {{ task.priority }}</li> -->
      <li v-for="task in filteredTasks" :key="task.id">
        {{ task.title }} ({{ task.status }}) - {{ task.priority }}
        <button @click="deleteTask(task.id)">Delete</button>
      </li>
    </ul>

    <p>Showing {{ filteredTasks.length }} of {{ tasks.length }} tasks ({{completedCount}} done)</p>

    <p v-if="validationErrors.title">{{ validationErrors.title[0] }}</p>
    <!-- <p v-if="valdiationErorrs.priority">{{ validationErrors.priority[0] }}</p> -->

      <form @submit.prevent="createTask">
        <input type="text" v-model="form.title">
        <select name="status" id="" v-model="form.status">
          <option value="todo">ToDo</option>
          <option value="in_progress">In Progress</option>
          <option value="done">Done</option>
        </select>

        <select name="priority" id="" v-model="form.priority">
          <option value="high">High</option>
          <option value="medium">Medium</option>
          <option value="low">Low</option>
        </select>

        <button type="submit" :disabled="submitting">Create Task</button>
      </form>
  </main>
</template>
