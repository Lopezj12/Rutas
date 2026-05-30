<template>
  <div class="container mt-4">
    <h1>Sistema de Rutas Óptimas</h1>

    <div class="card mb-4">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Origen</label>
            <input 
              v-model="form.origen" 
              @blur="geocodificar('origen')"
              class="form-control" 
              placeholder="Ej: Bogotá" 
            />
            <small class="text-success" v-if="coordenadas.origen">
              ✅ {{ coordenadas.origen.lat }}, {{ coordenadas.origen.lon }}
            </small>
            <small class="text-danger" v-if="erroresCoordenadas.origen">
              ❌ {{ erroresCoordenadas.origen }}
            </small>
          </div>

          <div class="col-md-6 mb-3">
            <label>Destino</label>
            <input 
              v-model="form.destino"
              @blur="geocodificar('destino')"
              class="form-control" 
              placeholder="Ej: Medellín" 
            />
            <small class="text-success" v-if="coordenadas.destino">
              ✅ {{ coordenadas.destino.lat }}, {{ coordenadas.destino.lon }}
            </small>
            <small class="text-danger" v-if="erroresCoordenadas.destino">
              ❌ {{ erroresCoordenadas.destino }}
            </small>
          </div>
        </div>

        <button 
          @click="calcularRuta" 
          class="btn btn-primary" 
          :disabled="cargando || !coordenadas.origen || !coordenadas.destino">
          {{ cargando ? 'Calculando...' : 'Calcular Ruta' }}
        </button>
      </div>
    </div>

    <!-- Resultado -->
    <div class="card" v-if="resultado">
      <div class="card-header">
        <h5>Resultado</h5>
      </div>
      <div class="card-body">
        <p><strong>Distancia total:</strong> {{ resultado.distancia_total }}</p>
        <p><strong>Duración estimada:</strong> {{ resultado.duracion_total }}</p>

        <h6 class="mt-3">Tramos:</h6>
        <table class="table table-striped">
            <thead>
                <tr>
                <th>#</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Distancia</th>
                <th>Duración</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="tramo in resultado.tramos" :key="tramo.id">
                    <td>{{ tramo.orden }}</td>
                    <td>{{ tramo.inicio }}</td>
                    <td>{{ tramo.fin }}</td>
                    <td>{{ parseFloat(tramo.distancia).toFixed(2) }} km</td>
                    <td>{{ Math.round(parseFloat(tramo.duracion)) }} min</td>
                </tr>
            </tbody>
        </table>
      </div>
    </div>

    <!-- Error -->
    <div class="alert alert-danger mt-3" v-if="error">
      {{ error }}
    </div>
  </div>
</template>

<script setup>
    import axios from 'axios'
    import { ref } from 'vue'

    const form = ref({
        origen:  '',
        destino: '',
    })

    const coordenadas = ref({
        origen:  null,
        destino: null,
    })

    const erroresCoordenadas = ref({
        origen:  '',
        destino: '',
    })

    const resultado = ref(null)
    const cargando  = ref(false)
    const error     = ref('')

    // Geocodificar — convierte texto a coordenadas
    const geocodificar = async (tipo) => {
    const texto = tipo === 'origen' ? form.value.origen : form.value.destino

    if (!texto) return

    erroresCoordenadas.value[tipo] = ''
    coordenadas.value[tipo] = null

    try {
        const response = await axios.get('https://nominatim.openstreetmap.org/search', {
            params: {
                q:      texto,
                format: 'json',
                limit:  1,
            },
            headers: {
                'Accept-Language': 'es',
            },
            baseURL: '',
        })

        if (response.data.length === 0) {
            erroresCoordenadas.value[tipo] = 'No se encontró la ubicación'
            return
        }

        coordenadas.value[tipo] = {
            lat: parseFloat(response.data[0].lat),
            lon: parseFloat(response.data[0].lon),
        }

    } catch (e) {
        erroresCoordenadas.value[tipo] = 'Error al buscar la ubicación'
    }
    }

    const calcularRuta = async () => {
        try {
            cargando.value  = true
            error.value     = ''
            resultado.value = null
            console.log('Enviando datos al servidor:', {
                origen:           form.value.origen,
                destino:          form.value.destino,
                latitud_origen:   coordenadas.value.origen.lat,
                longitud_origen:  coordenadas.value.origen.lon,
                latitud_destino:  coordenadas.value.destino.lat,
                longitud_destino: coordenadas.value.destino.lon,
            })
            const response = await axios.post('/rutas/calcular', {
                origen:           form.value.origen,
                destino:          form.value.destino,
                latitud_origen:   coordenadas.value.origen.lat,
                longitud_origen:  coordenadas.value.origen.lon,
                latitud_destino:  coordenadas.value.destino.lat,
                longitud_destino: coordenadas.value.destino.lon,
            })

            console.log('Respuesta del servidor:', response)

            resultado.value = response.data.ruta

        } catch (e) {
            console.log(e)
            error.value = 'Error al calcular la ruta. Verifica los datos.'
        } finally {
            cargando.value = false
        }
    }
</script>