@props(['name', 'label', 'type' => 'text', 'error' => null, 'icon' => null, 'placeholder' => ''])

<div class="flex flex-col gap-2 w-full">
    @if(\)
        <label for="{{ \ }}" class="text-sm font-medium text-gray-400">{{ \ }}</label>
    @endif
    
    <div class="relative group">
        @if(\)
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-500 group-focus-within:text-[#1D4ED8] transition-colors">
                {!! \ !!}
            </div>
        @endif
        
        <input 
            type="{{ \ }}" 
            name="{{ \ }}" 
            id="{{ \ }}"
            placeholder="{{ \ }}"
            {{ \->merge([
                'class' => 'w-full h-12 md:h-14 bg-[rgba(255,255,255,0.04)] border rounded-[12px] text-white placeholder-gray-600 transition-all duration-300 focus:outline-none focus:ring-0 peer ' . 
                           (\ ? 'pl-11 pr-4' : 'px-4') . ' ' .
                           (\Cannot find path 'D:\Freelance\ticketgoo.com\ticket-goo-main\resources\css\app.css' because it does not exist. Cannot find path 'D:\Freelance\ticketgoo.com\ticket-goo-main\tailwind.config.js' because it does not exist. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. ? 'border-[#EF4444] focus:border-[#EF4444] focus:shadow-[0_0_15px_rgba(239,68,68,0.15)]' : 'border-[rgba(255,255,255,0.08)] hover:border-[rgba(255,255,255,0.15)] focus:border-[#1D4ED8] focus:shadow-[0_0_15px_rgba(29,78,216,0.14)]')
            ]) }}
        >
        
        <!-- Animated Focus Border specific to Kinetic Editorial -->
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px] bg-[#F97316] transition-all duration-300 peer-focus:w-full opacity-0 peer-focus:opacity-100 rounded-full blur-[1px]"></div>
    </div>
    
    @if(\Cannot find path 'D:\Freelance\ticketgoo.com\ticket-goo-main\resources\css\app.css' because it does not exist. Cannot find path 'D:\Freelance\ticketgoo.com\ticket-goo-main\tailwind.config.js' because it does not exist. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'.)
        <p class="text-xs text-[#EF4444] mt-1">{{ \Cannot find path 'D:\Freelance\ticketgoo.com\ticket-goo-main\resources\css\app.css' because it does not exist. Cannot find path 'D:\Freelance\ticketgoo.com\ticket-goo-main\tailwind.config.js' because it does not exist. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. A parameter cannot be found that matches parameter name 'Chord'. }}</p>
    @endif
</div>
