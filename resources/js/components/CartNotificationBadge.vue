<template>
  <li class="font-sans block mt-2 lg:inline-block lg:mt-0 lg:ml-6 align-middle text-black hover:text-gray-700">
    <a href="javascript:;" role="button" class="relative flex open-cart-sidebar">
      <svg class="flex-1 w-8 h-8 fill-current" viewbox="0 0 24 24">
        <path d="M17,18C15.89,18 15,18.89 15,20A2,2 0 0,0 17,22A2,2 0 0,0 19,20C19,18.89 18.1,18 17,18M1,2V4H3L6.6,11.59L5.24,14.04C5.09,14.32 5,14.65 5,15A2,2 0 0,0 7,17H19V15H7.42A0.25,0.25 0 0,1 7.17,14.75C7.17,14.7 7.18,14.66 7.2,14.63L8.1,13H15.55C16.3,13 16.96,12.58 17.3,11.97L20.88,5.5C20.95,5.34 21,5.17 21,5A1,1 0 0,0 20,4H5.21L4.27,2M7,18C5.89,18 5,18.89 5,20A2,2 0 0,0 7,22A2,2 0 0,0 9,20C9,18.89 8.1,18 7,18Z"/>
      </svg>
      <span v-if="count > 0" class="notification-count absolute right-0 top-0 rounded-full bg-secondary w-5 h-5 top right p-0 m-0 text-white font-mono text-sm leading-tight text-center">
        {{ count }}
      </span>
    </a>
  </li>
</template>

<script>
export default {
  name: 'CartNotificationBadge',
  props: {
    count: {
      type: Number,
      default: 0
    }
  }
}
</script>

<style scoped>
.notification-count {
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  transform: translate(25%, -25%);
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
}
</style>