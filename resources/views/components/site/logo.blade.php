@props(['class' => 'h-7 w-auto'])
<img src="{{ asset('home/img/logo_blue.png') }}" alt="" class="{{ $class }} dark:hidden" />
<img src="{{ asset('home/img/logo.png') }}" alt="" class="{{ $class }} hidden dark:block" />
