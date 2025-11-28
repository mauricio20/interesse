<template>
  <div class="container-fluid bg-dark min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary mb-4">
      <div class="container-fluid">
        <span class="navbar-brand text-info">Interesse Test</span>
        <div class="d-flex align-items-center">
          <span class="text-light me-3">{{ user.name }} ({{ user.type }})</span>
          <button class="btn btn-outline-info btn-sm" @click="logout">Cerrar Sesión</button>
        </div>
      </div>
    </nav>

    <!-- Admin Upload Section -->
    <div v-if="user.type === 'admin'" class="container mb-5">
      <div class="card bg-dark border-secondary">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0">Carga de Archivo Excel</h5>
        </div>
        <div class="card-body">
          <div 
            class="drop-zone" 
            :class="{ 'drag-over': isDragging }"
            @drop.prevent="handleDrop"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
          >
            <div v-if="!selectedFile" class="text-center p-5">
              <i class="bi bi-cloud-upload fs-1 text-muted"></i>
              <p class="mt-3 text-light">Arrastra un archivo Excel aquí o haz clic para seleccionar</p>
              <input 
                type="file" 
                ref="fileInput" 
                @change="handleFileSelect" 
                accept=".xlsx,.xls"
                class="d-none"
              >
              <button class="btn btn-info" @click="$refs.fileInput.click()">
                Seleccionar Archivo
              </button>
            </div>
            
            <div v-else class="text-center p-4">
              <i class="bi bi-file-earmark-excel fs-1 text-success"></i>
              <p class="mt-2 mb-3 text-light">{{ selectedFile.name }}</p>
              <button class="btn btn-success me-2" @click="uploadFile" :disabled="uploading">
                <span v-if="uploading" class="spinner-border spinner-border-sm me-2"></span>
                {{ uploading ? 'Subiendo...' : 'Subir Archivo' }}
              </button>
              <button class="btn btn-secondary" @click="clearFile" :disabled="uploading">
                Cancelar
              </button>
            </div>
          </div>
          
          <div v-if="uploadMessage" class="alert mt-3" :class="uploadSuccess ? 'alert-success' : 'alert-danger'">
            {{ uploadMessage }}
          </div>
        </div>
      </div>
    </div>

    <!-- People List Section -->
    <div class="container">
      <div class="card bg-dark border-secondary">
        <div class="card-header bg-info text-dark">
          <h5 class="mb-0">Listado de Personas</h5>
        </div>
        <div class="card-body">
          <div v-if="loading" class="text-center p-5">
            <div class="spinner-border text-info" role="status">
              <span class="visually-hidden">Cargando...</span>
            </div>
          </div>
          
          <div v-else>
            <table class="table table-dark table-hover">
              <thead class="table-secondary">
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Apellido Paterno</th>
                  <th>Apellido Materno</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="person in people" :key="person.id">
                  <td>{{ person.id }}</td>
                  <td>{{ person.first_name }}</td>
                  <td>{{ person.last_name }}</td>
                  <td>{{ person.second_last_name || '-' }}</td>
                  <td>
                    <button class="btn btn-sm btn-info" @click="showDetails(person.id)">
                      Ver Detalles
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
            
            <!-- Pagination -->
            <nav v-if="pagination.last_page > 1">
              <ul class="pagination justify-content-center">
                <li 
                  v-for="page in visiblePages" 
                  :key="page" 
                  class="page-item" 
                  :class="{ active: page === pagination.current_page }"
                >
                  <a class="page-link" :class="page === pagination.current_page ? 'bg-info text-dark' : 'bg-dark text-info border-secondary'" href="#" @click.prevent="changePage(page)">{{ page }}</a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <!-- Person Details Modal -->
    <div class="modal fade" id="personModal" tabindex="-1" ref="personModal">
      <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-light border-secondary">
          <div class="modal-header border-secondary">
            <h5 class="modal-title">Detalles de Persona</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body" v-if="selectedPerson">
            <h6 class="text-info">Información Personal</h6>
            <p><strong>Nombre:</strong> {{ selectedPerson.first_name }} {{ selectedPerson.last_name }} {{ selectedPerson.second_last_name }}</p>
            
            <hr class="border-secondary">
            
            <h6 class="text-info">Teléfonos</h6>
            <ul v-if="selectedPerson.phones && selectedPerson.phones.length">
              <li v-for="phone in selectedPerson.phones" :key="phone.id">
                {{ phone.phone_number }}
              </li>
            </ul>
            <p v-else class="text-muted">Sin teléfonos registrados</p>
            
            <hr class="border-secondary">
            
            <h6 class="text-info">Direcciones</h6>
            <div v-if="selectedPerson.addresses && selectedPerson.addresses.length">
              <div v-for="address in selectedPerson.addresses" :key="address.id" class="mb-3">
                <p class="mb-1">
                  <strong>Calle:</strong> {{ address.street }}
                </p>
                <p class="mb-1" v-if="address.exterior_number">
                  <strong>Número Exterior:</strong> {{ address.exterior_number }}
                </p>
                <p class="mb-1" v-if="address.interior_number">
                  <strong>Número Interior:</strong> {{ address.interior_number }}
                </p>
                <p class="mb-1"><strong>Colonia:</strong> {{ address.neighborhood }}</p>
                <p class="mb-0"><strong>CP:</strong> {{ address.postal_code }}</p>
              </div>
            </div>
            <p v-else class="text-muted">Sin direcciones registradas</p>
          </div>
          <div class="modal-footer border-secondary">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import { Modal } from 'bootstrap';

export default {
  name: 'Dashboard',
  data() {
    return {
      user: JSON.parse(localStorage.getItem('user') || '{}'),
      people: [],
      loading: false,
      pagination: {
        current_page: 1,
        last_page: 1,
        per_page: 100,
        total: 0
      },
      selectedPerson: null,
      selectedFile: null,
      isDragging: false,
      uploading: false,
      uploadMessage: '',
      uploadSuccess: false,
      personModal: null
    }
  },
  computed: {
    visiblePages() {
      const pages = [];
      const current = this.pagination.current_page;
      const last = this.pagination.last_page;
      
      for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) {
        pages.push(i);
      }
      
      return pages;
    }
  },
  mounted() {
    this.fetchPeople();
    this.personModal = new Modal(this.$refs.personModal);
  },
  methods: {
    async fetchPeople(page = 1) {
      this.loading = true;
      try {
        const token = localStorage.getItem('access_token');
        const response = await axios.get(`/api/people?page=${page}`, {
          headers: { Authorization: `Bearer ${token}` }
        });
        
        this.people = response.data.data;
        this.pagination = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          per_page: response.data.per_page,
          total: response.data.total
        };
      } catch (err) {
        console.error('Error fetching people:', err);
        if (err.response?.status === 401) {
          this.logout();
        }
      } finally {
        this.loading = false;
      }
    },
    
    async showDetails(id) {
      try {
        const token = localStorage.getItem('access_token');
        const response = await axios.get(`/api/people/${id}`, {
          headers: { Authorization: `Bearer ${token}` }
        });
        
        this.selectedPerson = response.data;
        this.personModal.show();
      } catch (err) {
        console.error('Error fetching person details:', err);
      }
    },
    
    changePage(page) {
      if (page >= 1 && page <= this.pagination.last_page) {
        this.fetchPeople(page);
      }
    },
    
    goToPreviousPage() {
      if (this.pagination.current_page > 1) {
        this.changePage(this.pagination.current_page - 1);
      }
    },
    
    goToNextPage() {
      if (this.pagination.current_page < this.pagination.last_page) {
        this.changePage(this.pagination.current_page + 1);
      }
    },
    
    handleDrop(e) {
      this.isDragging = false;
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        this.validateAndSetFile(files[0]);
      }
    },
    
    handleFileSelect(e) {
      const files = e.target.files;
      if (files.length > 0) {
        this.validateAndSetFile(files[0]);
      }
    },
    
    validateAndSetFile(file) {
      const validTypes = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'];
      const validExtensions = ['.xlsx', '.xls'];
      const extension = file.name.substring(file.name.lastIndexOf('.')).toLowerCase();
      
      if (validTypes.includes(file.type) || validExtensions.includes(extension)) {
        this.selectedFile = file;
        this.uploadMessage = '';
      } else {
        this.uploadMessage = 'Solo se permiten archivos Excel (.xlsx, .xls)';
        this.uploadSuccess = false;
      }
    },
    
    clearFile() {
      this.selectedFile = null;
      this.uploadMessage = '';
      if (this.$refs.fileInput) {
        this.$refs.fileInput.value = '';
      }
    },
    
    async uploadFile() {
      if (!this.selectedFile) return;
      
      this.uploading = true;
      this.uploadMessage = '';
      
      const formData = new FormData();
      formData.append('file', this.selectedFile);
      
      try {
        const token = localStorage.getItem('access_token');
        await axios.post('/api/import', formData, {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'multipart/form-data'
          }
        });
        
        this.uploadMessage = 'Archivo cargado y procesado exitosamente';
        this.uploadSuccess = true;
        this.clearFile();
        this.fetchPeople(); // Refresh the list
      } catch (err) {
        this.uploadMessage = err.response?.data?.message || 'Error al cargar el archivo';
        this.uploadSuccess = false;
      } finally {
        this.uploading = false;
      }
    },
    
    logout() {
      localStorage.removeItem('access_token');
      localStorage.removeItem('user');
      this.$router.push('/login');
    }
  }
}
</script>

<style scoped>
.drop-zone {
  border: 2px dashed #6c757d;
  border-radius: 8px;
  transition: all 0.3s;
  background-color: #1a1a1a;
}

.drop-zone.drag-over {
  border-color: #0dcaf0;
  background-color: #1e3a4a;
}

.table {
  margin-bottom: 0;
}

.min-vh-100 {
  min-height: 100vh;
}
</style>
