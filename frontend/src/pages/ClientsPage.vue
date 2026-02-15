<template>
  <div class="container">
    <div class="pageHeader">
      <p class="pageTitle">Client List</p>
      <button class="btnPrimary" @click="openNew">New Client</button>
    </div>

    <div v-if="err" class="err">{{ err }}</div>

    <div class="card">
      <div class="dtControls">
        <div class="dtLeft">
          <span>Show</span>
          <select class="dtSelect" v-model.number="pageSize" @change="page=1">
            <option :value="10">10</option>
            <option :value="25">25</option>
            <option :value="50">50</option>
            <option :value="100">100</option>
          </select>
          <span>entries</span>

          <label class="dtToggle">
            <input type="checkbox" v-model="showDeleted" />
            Show Deleted
          </label>
        </div>

        <div class="dtRight">
          <label class="dtSearchLabel">Search:</label>
          <input class="dtSearchInput" v-model.trim="q" />
        </div>
      </div>

      <table class="table striped compact">
        <thead>
        <tr>
          <th>Client Name</th>
          <th>Billing Emails</th>
          <th class="colGps" style="text-align:center">Map Link</th>
          <th class="colSafer" style="text-align:center">SAFER Info</th>
        </tr>
        </thead>

        <tbody>
        <tr v-for="c in paged" :key="c.client_id">
          <td>
            <a href="#" class="link" @click.prevent="openEdit(c)">{{ c.client_name }}</a>
            <span v-if="Number(c.is_deleted) === 1" class="pill">DELETED</span>
          </td>

          <td>{{ c.billing_emails || '' }}</td>

          <td class="colGps" style="text-align:center">
            <a v-if="hasGps(c)" :href="mapUrl(c)" target="_blank" class="mapLink">🗺️</a>
            <span v-else>—</span>
          </td>

          <td class="colSafer" style="text-align:center">
            <a v-if="c.usdot_number" :href="saferUrl(c.usdot_number)" target="_blank" class="saferLink">SAFER</a>
            <span v-else>—</span>
          </td>
        </tr>

        <tr v-if="paged.length === 0">
          <td colspan="4" class="empty">No clients found.</td>
        </tr>
        </tbody>
      </table>

      <div class="dtFooter">
        <div class="dtInfo">
          Showing {{ startRow }} to {{ endRow }} of {{ filtered.length }}
        </div>

        <div class="dtPager">
          <button class="dtPagerBtn" :disabled="page<=1" @click="page--">Previous</button>
          <button class="dtPagerBtn" :disabled="page>=totalPages" @click="page++">Next</button>
        </div>
      </div>
    </div>

    <ClientModal
        :open="modalOpen"
        :client="selected"
        @close="modalOpen=false"
        @saved="onChanged"
    />
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import ClientModal from '../components/ClientModal.vue'
import { listClients } from '../api/clients.js'

const rows = ref([])
const err = ref('')
const q = ref('')

const showDeleted = ref(false)

const page = ref(1)
const pageSize = ref(25)

const modalOpen = ref(false)
const selected = ref(null)

onMounted(() => reload())
watch(q, () => page.value = 1)
watch(showDeleted, () => { page.value = 1; reload() })

async function reload() {
  err.value = ''
  try {
    const data = await listClients(showDeleted.value)
    rows.value = Array.isArray(data) ? data : (data?.data ?? [])
  } catch (e) {
    err.value = e?.message || String(e)
  }
}

function openEdit(c){ selected.value = c; modalOpen.value = true }
function openNew(){ selected.value = null; modalOpen.value = true }

const filtered = computed(() => {
  if (!q.value) return rows.value
  const s = q.value.toLowerCase()
  return rows.value.filter(c => JSON.stringify(c).toLowerCase().includes(s))
})

const totalPages = computed(() => Math.max(1, Math.ceil(filtered.value.length / pageSize.value)))

const paged = computed(() => {
  const start = (page.value - 1) * pageSize.value
  return filtered.value.slice(start, start + pageSize.value)
})

const startRow = computed(() => (filtered.value.length ? (page.value - 1) * pageSize.value + 1 : 0))
const endRow = computed(() => Math.min(page.value * pageSize.value, filtered.value.length))

function hasGps(c){ return c.latitude && c.longitude }
function mapUrl(c){ return `http://maps.google.com/?q=${c.latitude},${c.longitude}` }
function saferUrl(dot){
  return `https://safer.fmcsa.dot.gov/query.asp?searchtype=ANY&query_type=queryCarrierSnapshot&query_param=USDOT&original_query_param=NAME&query_string=${dot}`
}

async function onChanged(){
  modalOpen.value=false
  await reload()
}
</script>
