<template>
  <div class="container mt-5">
    <div class="breadcrumb-section mb-4">
      <nav class="breadcrumb">
        <router-link to="/show_product" class="breadcrumb-link breadcrumb-active">เพิ่มข้อมูลสินค้า</router-link>
        <span class="breadcrumb-separator">|</span>
        <span class="breadcrumb-current">แสดงข้อมูล</span>
      </nav>
    </div>

    <h2 class="fw-bold mb-4">รายการสินค้า</h2>

    <div v-if="loading" class="text-center my-5">
      <div class="spinner-border text-primary"></div>
    </div>

    <div v-else-if="products.length === 0" class="text-center my-5">
      <div class="alert alert-warning">ไม่มีข้อมูลสินค้าในระบบ</div>
    </div>

    <div v-else class="table-responsive">
      <table class="table table-hover table-bordered shadow-sm">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>ชื่อสินค้า</th>
            <th>รายละเอียด</th>
            <th>ราคา</th>
            <th>จำนวน</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in products" :key="item.id">
            <td>{{ item.id }}</td>
            <td>{{ item.name }}</td>
            <td class="description-cell">{{ item.description || '-' }}</td>
            <td>
              {{ Number(item.price).toLocaleString('th-TH', { style: 'currency', currency: 'THB' }) }}
            </td>
            <td>{{ item.num }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const API_URL = 'http://localhost/vue_final_id68704511/php_api/product.php'
const products = ref([])
const loading = ref(true)

const fetchProducts = async () => {
  try {
    loading.value = true
    const res = await fetch(API_URL)
    const data = await res.json()

    // ✅ เรียงข้อมูลตาม ID จากน้อยไปมาก
    products.value = Array.isArray(data)
      ? data.sort((a, b) => a.id - b.id)
      : []

  } catch (err) {
    console.error('Fetch error:', err)
    alert('ไม่สามารถโหลดข้อมูลสินค้าได้ กรุณาตรวจสอบการเชื่อมต่อ API')
  } finally {
    loading.value = false
  }
}

onMounted(fetchProducts)
</script>

<style scoped>
.breadcrumb-section {
  padding-left: 10px;
}

.breadcrumb {
  margin-bottom: 0;
  background-color: transparent;
  padding: 0;
  display: flex;
  gap: 8px;
  font-size: 14px;
}

.breadcrumb-link {
  color: #28a745;
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s;
}

.breadcrumb-link:hover {
  color: #218838;
}

.breadcrumb-active {
  color: #28a745;
}

.breadcrumb-separator {
  color: #6c757d;
  margin: 0 4px;
}

.breadcrumb-current {
  color: #6c757d;
}

.table {
  table-layout: fixed;
}

.table th,
.table td {
  overflow: hidden;
  text-overflow: ellipsis;
}

.table th:nth-child(1),
.table td:nth-child(1) {
  width: 8%;
}

.table th:nth-child(2),
.table td:nth-child(2) {
  width: 20%;
}

.table th:nth-child(3),
.table td:nth-child(3) {
  width: 35%;
}

.table th:nth-child(4),
.table td:nth-child(4) {
  width: 18%;
}

.table th:nth-child(5),
.table td:nth-child(5) {
  width: 19%;
}

.description-cell {
  white-space: normal;
  word-break: break-word;
}
</style>