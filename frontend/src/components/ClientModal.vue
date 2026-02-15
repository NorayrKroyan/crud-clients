<template>
  <div v-if="open" class="modalOverlay" @click.self="emit('close')">
    <div class="modalCard">
      <div class="modalHeader">
        <div class="modalTitle">
          Client Form
          <span v-if="Number(form.is_deleted) === 1" class="pillDeleted">DELETED</span>
        </div>
        <button class="iconBtn" @click="emit('close')" aria-label="Close">✕</button>
      </div>

      <div class="modalBody">
        <div class="formTwoCol">
          <!-- LEFT -->
          <div class="formCol">
            <div class="row">
              <div class="lbl">Client Name:</div>
              <div class="ctl">
                <input class="input" v-model.trim="form.client_name" type="text" />
              </div>
            </div>

            <div class="row">
              <div class="lbl">Mailing Address:</div>
              <div class="ctl">
                <textarea class="textarea" v-model.trim="form.mailing_address" rows="3"></textarea>
              </div>
            </div>

            <div class="row">
              <div class="lbl">USDOT Number:</div>
              <div class="ctl">
                <input class="input" v-model.trim="form.usdot_number" type="text" />
              </div>
            </div>

            <div class="row">
              <div class="lbl">Drive ID:</div>
              <div class="ctl">
                <input class="input" v-model.trim="form.id_drive" type="text" />
              </div>
            </div>
          </div>

          <!-- RIGHT -->
          <div class="formCol">
            <div class="row">
              <div class="lbl">Billing Week Start:</div>
              <div class="ctl">
                <v-select
                    class="vselect"
                    :options="weekDays"
                    label="label"
                    :reduce="o => Number(o.value)"
                    v-model="form.billing_week_startdate"
                    :clearable="true"
                    :searchable="true"
                    placeholder="—"
                />
              </div>
            </div>

            <div class="row">
              <div class="lbl">Days to Pay:</div>
              <div class="ctl">
                <input class="input" v-model.number="form.days_to_pay" type="number" min="0" max="150" />
              </div>
            </div>

            <div class="row">
              <div class="lbl">QuickPay %:</div>
              <div class="ctl">
                <input class="input" v-model.number="form.quickpay_cost_percent" type="number" step="0.01" min="0" max="100" />
              </div>
            </div>

            <!-- ✅ BizDev Contact shows First Last, saves ID -->
            <div class="row">
              <div class="lbl">BizDev Contact:</div>
              <div class="ctl">
                <v-select
                    class="vselect"
                    :options="contacts"
                    label="name"
                    :reduce="o => Number(o.id)"
                    v-model="form.bizdev_contact_id"
                    :clearable="true"
                    :searchable="true"
                    placeholder="—"
                />
              </div>
            </div>

            <!-- ✅ Billing Contact shows First Last, saves ID -->
            <div class="row">
              <div class="lbl">Billing Contact:</div>
              <div class="ctl">
                <v-select
                    class="vselect"
                    :options="contacts"
                    label="name"
                    :reduce="o => Number(o.id)"
                    v-model="form.billing_contact_id"
                    :clearable="true"
                    :searchable="true"
                    placeholder="—"
                />
              </div>
            </div>
          </div>
        </div>

        <!-- Billing (FULL WIDTH) -->
        <div class="row rowSpan">
          <div class="lbl">Billing Email(s):</div>
          <div class="ctl">
            <div class="billingHeader">
              <div class="billingHint">(separate multiple emails with a comma)</div>
            </div>
            <textarea class="textarea" v-model.trim="form.billing_emails" rows="3" maxlength="255"></textarea>
          </div>
        </div>

        <!-- GPS -->
        <div class="formTwoCol rowSpan">
          <div class="formCol">
            <div class="row">
              <div class="lbl">Latitude:</div>
              <div class="ctl">
                <input class="input inputSm" v-model.trim="form.latitude" type="text" maxlength="12" />
              </div>
            </div>
          </div>

          <div class="formCol">
            <div class="row">
              <div class="lbl">Longitude:</div>
              <div class="ctl">
                <input class="input inputSm" v-model.trim="form.longitude" type="text" maxlength="12" />
              </div>
            </div>
          </div>
        </div>

        <div v-if="error" class="err" style="margin-top:12px;">{{ error }}</div>
      </div>

      <div class="modalFooter">
        <div class="actions">
          <button
              v-if="!isNew && Number(form.is_deleted) === 0"
              class="btnDanger"
              :disabled="saving"
              @click="onDelete"
          >
            Delete
          </button>

          <button
              v-if="!isNew && Number(form.is_deleted) === 1"
              class="btn"
              :disabled="saving"
              @click="onRestore"
          >
            Restore
          </button>
        </div>

        <div class="actions">
          <button class="btnPrimary" :disabled="saving || !canSave" @click="onSave">
            {{ saving ? 'Saving…' : 'Save and return' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue'
import vSelect from 'vue-select'

import {
  createClient,
  updateClient,
  softDeleteClient,
  restoreClient,
  listContacts,
} from '../api/clients.js'

defineOptions({
  components: { 'v-select': vSelect }
})

const props = defineProps({
  open: { type: Boolean, default: false },
  client: { type: Object, default: null },
})

const emit = defineEmits(['close', 'saved'])

const saving = ref(false)
const error = ref('')
const contacts = ref([])

const weekDays = [
  { value: 0, label: 'Sunday' },
  { value: 1, label: 'Monday' },
  { value: 2, label: 'Tuesday' },
  { value: 3, label: 'Wednesday' },
  { value: 4, label: 'Thursday' },
  { value: 5, label: 'Friday' },
  { value: 6, label: 'Saturday' },
]

const form = reactive({
  client_id: null,
  client_name: '',
  mailing_address: '',
  billing_emails: '',
  usdot_number: '',
  id_drive: '',
  latitude: '',
  longitude: '',
  billing_week_startdate: null,
  days_to_pay: '',
  quickpay_cost_percent: '',
  bizdev_contact_id: null,
  billing_contact_id: null,
  is_deleted: 0,
})

const isNew = computed(() => !form.client_id)
const canSave = computed(() => String(form.client_name || '').trim().length > 0)

watch(
    () => props.open,
    async (v) => {
      if (!v) return
      error.value = ''

      // ✅ load contacts (id + name = "First Last")
      try {
        const rows = await listContacts()
        contacts.value = Array.isArray(rows) ? rows : (rows?.data ?? [])
      } catch {
        contacts.value = []
      }

      const c = props.client

      if (!c) {
        Object.assign(form, {
          client_id: null,
          client_name: '',
          mailing_address: '',
          billing_emails: '',
          usdot_number: '',
          id_drive: '',
          latitude: '',
          longitude: '',
          billing_week_startdate: null,
          days_to_pay: '',
          quickpay_cost_percent: '',
          bizdev_contact_id: null,
          billing_contact_id: null,
          is_deleted: 0,
        })
        return
      }

      Object.assign(form, {
        client_id: c.client_id ?? null,
        client_name: c.client_name ?? '',
        mailing_address: c.mailing_address ?? '',
        billing_emails: c.billing_emails ?? '',
        usdot_number: c.usdot_number ?? '',
        id_drive: c.id_drive ?? '',
        latitude: c.latitude ?? '',
        longitude: c.longitude ?? '',
        billing_week_startdate:
            (c.billing_week_startdate === null || c.billing_week_startdate === undefined)
                ? null
                : Number(c.billing_week_startdate),
        days_to_pay: (c.days_to_pay === null || c.days_to_pay === undefined) ? '' : Number(c.days_to_pay),
        quickpay_cost_percent:
            (c.quickpay_cost_percent === null || c.quickpay_cost_percent === undefined) ? '' : Number(c.quickpay_cost_percent),

        // ✅ store IDs only
        bizdev_contact_id: c.bizdev_contact_id ? Number(c.bizdev_contact_id) : null,
        billing_contact_id: c.billing_contact_id ? Number(c.billing_contact_id) : null,

        is_deleted: Number(c.is_deleted ?? 0),
      })
    },
    { immediate: true }
)

function payload() {
  const toNumOrNull = (v) => (v === '' || v === null || v === undefined) ? null : Number(v)

  return {
    client_name: form.client_name,
    mailing_address: form.mailing_address || null,
    billing_emails: form.billing_emails || null,
    usdot_number: form.usdot_number || null,
    id_drive: form.id_drive || null,
    latitude: form.latitude === '' ? null : Number(form.latitude),
    longitude: form.longitude === '' ? null : Number(form.longitude),

    billing_week_startdate: toNumOrNull(form.billing_week_startdate),
    days_to_pay: toNumOrNull(form.days_to_pay),
    quickpay_cost_percent: toNumOrNull(form.quickpay_cost_percent),

    // ✅ send contact IDs to DB
    bizdev_contact_id: form.bizdev_contact_id ? Number(form.bizdev_contact_id) : null,
    billing_contact_id: form.billing_contact_id ? Number(form.billing_contact_id) : null,
  }
}

async function onSave() {
  saving.value = true
  error.value = ''
  try {
    const res = isNew.value
        ? await createClient(payload())
        : await updateClient(form.client_id, payload())

    emit('saved', res)
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

async function onDelete() {
  saving.value = true
  error.value = ''
  try {
    await softDeleteClient(form.client_id)
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}

async function onRestore() {
  saving.value = true
  error.value = ''
  try {
    await restoreClient(form.client_id)
    emit('saved')
    emit('close')
  } catch (e) {
    error.value = e?.message || String(e)
  } finally {
    saving.value = false
  }
}
</script>

<style scoped>
.rowSpan { margin-top: 10px; }
.inputSm { max-width: 160px; }

.billingHeader {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  margin-bottom: 6px;
}
.billingHint { font-size: 12px; color: #777; }

.vselect :deep(.vs__dropdown-toggle){
  border: 1px solid #d1d5db;
  border-radius: 6px;
  padding: 2px 4px;
  min-height: 32px;
}
.vselect :deep(.vs__search),
.vselect :deep(.vs__selected){
  font-size: 13px;
}
</style>
