<div class="container-fluid" style="clear: both; width: 100%; display: block;">
    <div class="row justify-content-center text-center">
        <div class="col-12 col-md-10 col-lg-8 mx-auto">
            <div class="footer-content py-4">
                @php 
                    // Busca as configurações globais de forma segura
                    $customSetting = \Helper::getSetting(); 
                @endphp
                
                @if(!empty($customSetting->software_logo_white))
                    <img src="{{ asset('storage/' . $customSetting->software_logo_white) }}" class="mb-3" width="100">
                @else
                    <img src="{{ asset('assets/images/favicon.png') }}" class="mb-3" width="50">
                @endif
                
                <p class="text-white small opacity-75">
                    <strong>{{ $customSetting->software_name }}</strong> é uma comunidade dedicada a oferecer a melhor experiência aos jogadores. 
                    Estamos confiantes de que a {{ $customSetting->software_name }} revolucionará a indústria de cassinos online. 
                    Experimente! Divirta-se jogando e conquiste vitórias!
                </p>

                <div class="footer-bottom mt-4 border-top border-secondary pt-3">
                    <p class="small text-muted mb-0">©2026 Viper TODOS OS DIREITOS RESERVADOS</p>
                    <p class="small">Desenvolvido ♥ por: <a href="https://www.instagram.com/victormsalatiel" target="_blank" class="text-success" style="text-decoration: none;">Victormsalatiel</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
