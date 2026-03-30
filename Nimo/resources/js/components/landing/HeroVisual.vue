<script setup lang="ts">
import { TresCanvas } from '@tresjs/core'
import { Stars, Float, ContactShadows } from '@tresjs/cientos'
</script>

<template>
  <div class="absolute inset-0 -z-10">
    <TresCanvas clear-color="#0f172a" alpha>
      <TresPerspectiveCamera :position="[0, 0, 5]" />
      
      <Stars :radius="100" :depth="50" :count="5000" :factor="4" :saturation="0" fade />

      <Float :speed="2" :rotationIntensity="0.5" :floatIntensity="1">
        <TresMesh :position="[2, 0, 0]">
          <TresTorusKnotGeometry :args="[1, 0.3, 128, 16]" />
          <TresMeshNormalMaterial />
        </TresMesh>
      </Float>

      <ContactShadows :opacity="0.2" :blur="3" />
      <TresAmbientLight :intensity="1" />
      <TresDirectionalLight :position="[5, 5, 5]" :intensity="2" />
    </TresCanvas>
  </div>
</template>