<template>
  <div class="container bg-dark min-vh-100">
    <div class="row justify-content-center align-items-center min-vh-100">
      <div class="col-md-6 col-lg-4">
        <div class="card shadow bg-dark border-secondary">
          <div class="card-body p-4">
            <h2 class="card-title text-center mb-4 text-info">Interesse Test</h2>
            <h5 class="text-center text-light mb-4">Iniciar Sesión</h5>
            
            <div v-if="error" class="alert alert-danger" role="alert">
              {{ error }}
            </div>
            
            <form @submit.prevent="login">
              <div class="mb-3">
                <label for="email" class="form-label text-light">Email</label>
                <input 
                  type="email" 
                  class="form-control bg-dark text-light border-secondary" 
                  id="email" 
                  v-model="email" 
                  required
                  placeholder="admin@example.com"
                >
              </div>
              
              <div class="mb-3">
                <label for="password" class="form-label text-light">Contraseña</label>
                <input 
                  type="password" 
                  class="form-control bg-dark text-light border-secondary" 
                  id="password" 
                  v-model="password" 
                  required
                  placeholder="password"
                >
              </div>
              
              <button type="submit" class="btn btn-info w-100" :disabled="loading">
                <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
                {{ loading ? 'Iniciando...' : 'Iniciar Sesión' }}
              </button>
            </form>
            
            <div class="mt-3 text-center text-light small">
              <p class="mb-0">Usuarios de prueba:</p>
              <p class="mb-0">Admin: admin@example.com / password</p>
              <p class="mb-0">Usuario: user@example.com / password</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Login',
  data() {
    return {
      email: '',
      password: '',
      error: '',
      loading: false
    }
  },
  methods: {
    async login() {
      this.error = '';
      this.loading = true;
      
      try {
        const response = await axios.post('/api/login', {
          email: this.email,
          password: this.password
        });
        
        localStorage.setItem('access_token', response.data.access_token);
        localStorage.setItem('user', JSON.stringify(response.data.user));
        
        this.$router.push('/dashboard');
      } catch (err) {
        this.error = err.response?.data?.message || 'Error al iniciar sesión';
      } finally {
        this.loading = false;
      }
    }
  }
}
</script>

<style scoped>
.min-vh-100 {
  min-height: 100vh;
}

.form-control:focus {
  background-color: #1a1a1a;
  border-color: #0dcaf0;
  color: #fff;
}
</style>
