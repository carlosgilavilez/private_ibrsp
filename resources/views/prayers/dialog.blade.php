<section data-portal-dialog-content data-dialog-title="{{ $prayer->exists ? 'Editar pedido de oração' : 'Compartilhar um pedido de oração' }}">
    <p class="muted dialog-intro">Escolha com quem deseja compartilhar seu motivo de oração.</p>
    @include('prayers.fields')
</section>
