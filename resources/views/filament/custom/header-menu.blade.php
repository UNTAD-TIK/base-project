<!-- Menu Button Only in Header -->
<div class="flex items-center gap-2 mr-4">
    <button
        type="button"
        x-data
        @click="$dispatch('open-modal', { id: 'custom-menu-modal' })"
        class="fi-icon-btn relative inline-flex items-center justify-center outline-none transition duration-75 focus:ring-2 rounded-lg fi-color-gray fi-btn-color-gray fi-btn-size-md fi-size-md gap-1.5 px-3 py-2 text-sm fi-btn-outlined group ring-1 shadow-sm bg-white text-gray-950 hover:bg-gray-50 focus:ring-primary-600 ring-gray-950/10 dark:bg-white/5 dark:text-white dark:hover:bg-white/10 dark:ring-white/20 dark:hover:ring-white/30"
    >
        <x-filament::icon
            icon="heroicon-o-arrow-path-rounded-square"
            class="w-5 h-5"
        />
    </button>
</div>

<!-- Modal -->
<x-filament::modal 
    id="custom-menu-modal" 
    width="sm"
    :slide-over="true"
    alignment="end"
>
    <x-slot name="heading">
        <span class="block w-full text-center">Switch Roles</span>
    </x-slot>

    <!-- Modal Content -->
    <div style="width: 100%; height: 100%; min-height: 300px; display: flex; align-items: center; justify-content: center; padding: 1rem;">
        <div style="width: 100%; display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: center; gap: 1.5rem;">
            @foreach ($roles as $role)
                <form method="POST" action="{{ route('switch-role') }}" style="display: inline;">
                    @csrf
                    <input type="hidden" name="role_id" value="{{ $role->id }}">
                    <x-filament::button
                        type="submit"
                        style="width: 130px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.5rem; padding: 1rem 1.5rem; border: 1px solid #d1d5db; background: {{ isset($activeRole) && $activeRole->id == $role->id ? '#4f39f6' : '#fff' }}; border-radius: 0.5rem; transition: background 0.2s, border 0.2s;"
                        color="gray"
                        :outlined="true"
                        onmousedown="this.style.background='#4f39f6';this.style.borderColor='#4f39f6';this.querySelector('span').style.color='#fff';this.querySelector('svg').style.color='#fff';"
                        onmouseup="this.style.background='{{ isset($activeRole) && $activeRole->id == $role->id ? '#4f39f6' : '#fff' }}';this.style.borderColor='#d1d5db';this.querySelector('span').style.color='{{ isset($activeRole) && $activeRole->id == $role->id ? '#fff' : 'var(--primary-500, #4f39f6)' }}';this.querySelector('svg').style.color='{{ isset($activeRole) && $activeRole->id == $role->id ? '#fff' : 'var(--primary-500, #4f39f6)' }}';"
                        onmouseleave="this.style.background='{{ isset($activeRole) && $activeRole->id == $role->id ? '#4f39f6' : '#fff' }}';this.style.borderColor='#d1d5db';this.querySelector('span').style.color='{{ isset($activeRole) && $activeRole->id == $role->id ? '#fff' : 'var(--primary-500, #4f39f6)' }}';this.querySelector('svg').style.color='{{ isset($activeRole) && $activeRole->id == $role->id ? '#fff' : 'var(--primary-500, #4f39f6)' }}';"
                    >
                        <x-filament::icon 
                            icon="heroicon-s-square-2-stack" 
                            style="color: {{ isset($activeRole) && $activeRole->id == $role->id ? '#fff' : 'var(--primary-500, #4f39f6)' }}; width: 2rem; height: 2rem; display: block; margin: 0 auto;" 
                        />
                        <span style="margin-top: 0.5rem; color: {{ isset($activeRole) && $activeRole->id == $role->id ? '#fff' : 'var(--primary-500, #4f39f6)' }}; font-size: 0.785rem; font-weight: 500; text-align: center; display: block; width: 100%;">
                            {{ Str::of($role->name)->replace('_', ' ')->title() }}
                        </span>
                    </x-filament::button>
                </form>
            @endforeach
        </div>
    </div>
</x-filament::modal>

@if(session('success'))
    <script>
        // Reload page after successful role switch to apply changes in Shield
        window.location.reload();
    </script>
@endif
