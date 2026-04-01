<template>
  <div id="app">
    <router-view/>
  </div>
</template>

<style>
body {
  padding-top: 0;
}

.bg-orange {
  background: linear-gradient(135deg, #f07a4b, #ff9a6c);
}

.dropdown-menu {
  border-radius: 10px;
  transition: 0.3s;
}

.dropdown-item:hover {
  background-color: #42b983;
  color: white;
}

.nav-item.dropdown > a {
  cursor: pointer;
}

.nav-link.router-link-exact-active {
  font-weight: bold;
  color: #42b983 !important;
}

.nav-link:hover,
.dropdown-toggle:hover {
  font-weight: bold;
  color: #42b983 !important;
  transition: all 0.3s ease;
}
</style>