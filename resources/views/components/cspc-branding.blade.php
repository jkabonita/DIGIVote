@php($compact = $compact ?? false)
<section class="cspc-branding {{ $compact ? 'cspc-branding--compact' : '' }}" aria-label="CSPC organizations">
    <div class="cspc-branding__item">
        <img src="{{ asset('branding/cspc-colleges.jpg') }}" alt="Camarines Sur Polytechnic Colleges logo">
        <span>Camarines Sur Polytechnic Colleges</span>
    </div>
    <div class="cspc-branding__item">
        <img src="{{ asset('branding/cspc-student-affairs.jpg') }}" alt="CSPC Student Affairs logo">
        <span>CSPC Student Affairs</span>
    </div>
    <div class="cspc-branding__item">
        <img src="{{ asset('branding/cspc-ssc.jpg') }}" alt="CSPC Supreme Student Council logo">
        <span>CSPC - Supreme Student Council</span>
    </div>
</section>
