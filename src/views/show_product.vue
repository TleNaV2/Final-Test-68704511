<script setup>
import { ref } from 'vue'

const API_URL = 'http://localhost/vue_final_id68704511/php_api/product.php'

const adding = ref(false)
const productForm = ref({ name: '', description: '', price: '', num: '' })

const addProduct = async () => {
  if (!productForm.value.name || !productForm.value.price || !productForm.value.num) {
    alert('กรุณากรอกชื่อสินค้า ราคา และจำนวนสินค้า')
    return
  }

  adding.value = true
  try {
    const res = await fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        action: 'create',
        name: productForm.value.name,
        description: productForm.value.description,
        price: productForm.value.price,
        num: productForm.value.num
      })
    })
    const result = await res.json()

    if (result.success) {
      alert('เพิ่มสินค้าสำเร็จ')
      productForm.value = { name: '', description: '', price: '', num: '' }
    } else {
      alert('เพิ่มสินค้าไม่สำเร็จ: ' + result.message)
    }
  } catch (err) {
    console.error('Add error:', err)
    alert('เพิ่มสินค้าไม่สำเร็จ กรุณาตรวจสอบการเชื่อมต่อ API')
  } finally {
    adding.value = false
  }
}
</script>

<template>
  <div class="form-container">
    <div class="breadcrumb-section">
      <nav class="breadcrumb-nav">
        <span class="breadcrumb-active">เพิ่มข้อมูลสินค้า</span>
        <span class="breadcrumb-separator">|</span>
        <router-link to="/show_data" class="breadcrumb-link">แสดงข้อมูล</router-link>
      </nav>
    </div>

    <div class="form-wrapper">
      <div class="form-card">
        <h2 class="form-title">เพิ่มข้อมูลสินค้า</h2>
        
        <form @submit.prevent="addProduct" class="product-form">
          <div class="form-group">
            <label for="productName" class="form-label">ชื่อสินค้า</label>
            <input 
              id="productName"
              v-model="productForm.name" 
              type="text"
              class="form-control" 
              placeholder="ชื่อสินค้า" 
            />
          </div>

          <div class="form-group">
            <label for="productDescription" class="form-label">รายละเอียด</label>
            <textarea 
              id="productDescription"
              v-model="productForm.description" 
              class="form-control" 
              placeholder="รายละเอียด"
              rows="2"
            ></textarea>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="productPrice" class="form-label">ราคา</label>
              <input 
                id="productPrice"
                v-model.number="productForm.price" 
                type="number" 
                class="form-control" 
                placeholder="ราคา"
                step="0.01"
              />
            </div>

            <div class="form-group">
              <label for="productQty" class="form-label">จำนวน</label>
              <input 
                id="productQty"
                v-model.number="productForm.num" 
                type="number" 
                class="form-control" 
                placeholder="จำนวน"
              />
            </div>
          </div>

          <button type="submit" class="btn btn-save" :disabled="adding">
            {{ adding ? 'กำลังบันทึก...' : 'บันทึกสินค้า' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.form-container {
  background-color: #f5f5f5;
  min-height: calc(100vh - 120px);
  padding: 40px 20px;
}

.breadcrumb-section {
  max-width: 500px;
  margin: 0 auto 40px;
  padding-left: 0;
}

.breadcrumb-nav {
  display: flex;
  gap: 8px;
  font-size: 13px;
  align-items: center;
}

.breadcrumb-active {
  color: #28a745;
  font-weight: 600;
  cursor: default;
}

.breadcrumb-separator {
  color: #999;
}

.breadcrumb-link {
  color: #666;
  text-decoration: none;
  transition: color 0.3s;
}

.breadcrumb-link:hover {
  color: #28a745;
}

.form-wrapper {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 20px 0;
}

.form-card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  padding: 40px;
  width: 100%;
  max-width: 500px;
}

.form-title {
  text-align: center;
  color: #333;
  margin-bottom: 30px;
  font-size: 24px;
  font-weight: 600;
}

.product-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-label {
  margin-bottom: 8px;
  font-weight: 500;
  color: #333;
  font-size: 14px;
}

.form-control {
  padding: 10px 12px;
  border: 1px solid #ddd;
  border-radius: 6px;
  font-size: 14px;
  transition: border-color 0.3s, box-shadow 0.3s;
  font-family: inherit;
}

.form-control:focus {
  outline: none;
  border-color: #28a745;
  box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1);
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.btn-save {
  background-color: #28a745;
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 6px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s, transform 0.2s;
  margin-top: 10px;
}

.btn-save:hover:not(:disabled) {
  background-color: #218838;
  transform: translateY(-1px);
}

.btn-save:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

@media (max-width: 576px) {
  .form-card {
    padding: 25px;
  }

  .form-title {
    font-size: 20px;
    margin-bottom: 25px;
  }

  .form-row {
    grid-template-columns: 1fr;
  }

  .form-container {
    padding: 20px 10px;
    min-height: calc(100vh - 100px);
  }
}
</style>