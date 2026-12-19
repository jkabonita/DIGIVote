@php($compact = $compact ?? false)
<section class="cspc-branding {{ $compact ? 'cspc-branding--compact' : '' }}" aria-label="CSPC organizations">
    <a class="cspc-branding__item cspc-branding__item--link" href="https://cspc.edu.ph/" target="_blank" rel="noopener noreferrer" aria-label="Visit Camarines Sur Polytechnic Colleges website">
        <img src="{{ asset('branding/cspc-colleges.jpg') }}" alt="Camarines Sur Polytechnic Colleges logo">
        <span>Camarines Sur Polytechnic Colleges</span>
    </a>
    <div class="cspc-branding__item">
        <img src="{{ asset('branding/cspc-student-affairs.jpg') }}" alt="CSPC Student Affairs logo">
        <span>CSPC - Student Affairs and Services</span>
    </div>
    <div class="cspc-branding__item">
        <img src="{{ asset('branding/cspc-ssc.jpg') }}" alt="CSPC Supreme Student Council logo">
        <span>CSPC - Supreme Student Council</span>
    </div>
</section>
