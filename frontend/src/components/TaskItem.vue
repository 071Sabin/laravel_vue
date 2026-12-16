<script setup>
    const props = defineProps({
        task: {
            type: Object,
            required: true
        }
    })

    const emit = defineEmits(['delete'])
    function handleDelete(){
        emit('delete', props.task.id)
    }
</script>

<template>
    <li>
        {{ task.title }} {{task.status}} - {{ task.priority }}
        <button @click="handleDelete">Delete</button>
    </li>
    
</template>