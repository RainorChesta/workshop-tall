<div class="flex">
    <div class="w-12 flex-1">
    <h1 class="text-green-500 text-2x1 font-bold">{{ $count }}</h1>
</div>   
<div class="w-128 flex-1"> 
    <button class="p-4 bg-red-500 rounded text-white" wire:click="increment">Tambah</button>
</div>
<div class="w-32 flex-1">
    <button class="p-4 bg-purple-500 rounded text-white" wire:click="decrement">Kurang</button>
</div>
<div class= "w-64 flex-1">
    <input type="text" wire:model.live="name" placeholder="Rainor">
    <p>Nama Anda: {{ $name }}</p>
</div>
<div x-data="{ open: false }">
  <button @click="open = !open">Toggle</button>
  <div x-show="open">Konten terlihat saat open true</div>

  <div x-data="{ open: false }">
  <button @click="open = true">Buka Modal</button>
  <div x-show="open" class="modal">
    Konten Modal
    <button @click="open = false">Tutup</button>
  </div>
</div>
</div>