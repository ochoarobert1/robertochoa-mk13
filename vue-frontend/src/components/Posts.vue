<template>
  <div class="posts">
    <h1>WordPress Posts</h1>
    <div v-if="loading">Loading posts...</div>
    <div v-else>
      <article v-for="post in posts" :key="post.id" class="post">
        <h2 v-html="post.title.rendered"></h2>
        <div v-html="post.excerpt.rendered"></div>
      </article>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'Posts',
  data() {
    return {
      posts: [],
      loading: true
    }
  },
  async mounted() {
    try {
      const response = await axios.get(`${process.env.VUE_APP_WP_API_URL}/posts`)
      this.posts = response.data
    } catch (error) {
      console.error('Error fetching posts:', error)
    } finally {
      this.loading = false
    }
  }
}
</script>

<style scoped>
.post {
  border: 1px solid #ddd;
  margin: 20px 0;
  padding: 20px;
  border-radius: 5px;
}
</style>