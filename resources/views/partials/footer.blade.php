<footer class="bg-dark text-white mt-auto py-4">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-4 mb-3 mb-md-0">
                <h5>{{ config('app.name', 'E-Shop') }}</h5>
                <p class="text-white-50">Votre boutique en ligne de confiance.</p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <h5>Liens Utiles</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Conditions Générales</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Politique de Confidentialité</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Suivez-nous</h5>
                <a href="#" class="text-white-50 me-2"><i class="bi bi-facebook fs-4"></i></a>
                <a href="#" class="text-white-50 me-2"><i class="bi bi-twitter fs-4"></i></a>
                <a href="#" class="text-white-50"><i class="bi bi-instagram fs-4"></i></a>
            </div>
        </div>
        <hr class="my-4">
        <p class="mb-0">© {{ date('Y') }} {{ config('app.name', 'E-Shop') }}. Tous droits réservés.</p>
    </div>
</footer>
