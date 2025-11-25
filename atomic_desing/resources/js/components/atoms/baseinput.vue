<template>
  <input 
    :type="type"
    :placeholder="placeholder"
    :value="modelValue"
    @input="$emit('update:modelValue', $event.target.value)"
    class="base-input"
  />
</template>

<script setup>
defineProps({
  type: {
    type: String,
    default: 'text'
  },
  placeholder: String,
  modelValue: String
});

defineEmits(['update:modelValue']);
</script>

<style>
.base-input {
  width: 100%;
  padding: 12px 16px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  font-size: 14px;
  outline: none;
  transition: all 0.3s ease;
  margin: auto;
}

.base-input:focus {
  border-color: var(--color-primary);
  box-shadow: 0 0 0 3px rgba(47, 128, 237, 0.1);
}

.base-input--search {
  padding-left: 40px;
  background-color: #F5F5F5;
  border: none;
}

.base-input::placeholder {
  color: #9E9E9E;
}
</style>