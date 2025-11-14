@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <h4 class="card-title">
            <i class="menu-icon tf-icons mdi mdi-truck-delivery-outline"></i>
            Entregas
        </h4>
        @if($mensagem = Session::get('mensagem'))
            <div class="alert alert-success alert-dismissible mt-3" role="alert">
                {{ $mensagem }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if($mensagem = Session::get('mensagem_erro'))
            <div class="alert alert-danger alert-dismissible mt-3" role="alert">
                {{ $mensagem }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <hr>
        <div class="row">
            <div class="col-md-12">
                <div id='calendar'></div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        eventTextColor: '#000000',
        plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list' ],
	    locale: 'pt-br',
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        defaultDate: "<?php echo date('Y-m-d');?>",
        navLinks: true, // can click day/week names to navigate views
        businessHours: true, // display business hours
        editable: true,
	    eventLimit: true,
	    displayEventEnd: true,
        events: '{{ route("entregas.listar_entregas") }}',
	    extraParams: function() {
			return {
				cachebuster: new Date().valueOf()
			};
		},
		eventClick: function(info) {
		    info.jsEvent.preventDefault(); // don't let the browser navigate
			pedido_id = info.event.id;
            window.location.href = "/pedidos/visualizar/" + pedido_id;
        }
    });

    calendar.render();
});
</script>
@endsection
