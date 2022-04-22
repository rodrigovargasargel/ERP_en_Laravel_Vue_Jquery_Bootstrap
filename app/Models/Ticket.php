<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\User;
use App\mantenedor_site;
use App\Mail\EmailAsignaTicket;
use  estacion;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class Ticket extends Model
{
    protected $table = 'tickets';
    public $timestamps = true;

    protected $fillable = ['origen_id', 'tipo_id', 'area_id', 'nivel_id','prioridad_id','cliente_id','servicios_id','estacion_id','tecnico_id','fecha_visita','hora_visita','estado_id','descripcion','usuarios_id','fecha_evento','hora_evento','ticket_horarios_id','nombre_solicitante','contacto_solicitante','ticket_calendario'];

    public function ticket_ot() {
        return $this->hasMany(TicketOt::class);
    }

    public function archivos()
    {
        return $this->hasMany(ticket_archivo::class, 'ticket_id', 'id');
    }

    public function ticket_tipo() {
        return $this->belongsTo(TicketTipo::class, 'tipo_id', 'id');
    }

    public function ticket_area() {
        return $this->belongsTo(TicketArea::class, 'area_id', 'id');
    }

    public function ticket_estado() {
        return $this->belongsTo(TicketEstado::class,'estado_id');
    }

    public function clientes() {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id');
    }

    public function servicios() {
        return $this->belongsTo(Servicio::class, 'servicios_id', 'Id');
    }

    public function ticket_origen()
    {
        return $this->belongsTo(TicketOrigen::class, 'origen_id');
    }

    public function ticket_nivel()
    {
        return $this->belongsTo(TicketNivel::class, 'nivel_id', 'id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuarios_id','id')->with('area');
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'tecnico_id','id')->with('area');
    }

    public function ticket_prioridad()
    {
        return $this->belongsTo(TicketPrioridad::class, 'prioridad_id', 'id');
    }

    public function ticket_auditorias()
    {
        return $this->hasMany(TicketAuditoria::class, 'tickets_id', 'id');
    }
    public function estacion()
    {
        return $this->belongsTo(mantenedor_site::class, 'estacion_id', 'id');
    }

    public function comentarios_tickets()
    {
        return $this->hasMany(TicketComentario::class, 'tickets_id', 'id');
    }


    public function ticket_cierre()
    {
        return $this->hasOne(TicketCierre::class, 'ticket_id', 'id');
    }


    public function ticket_horario()
    {
        return $this->belongsTo(TicketHorario::class, 'ticket_horarios_id', 'id');

    }

    public static function crea_ticket_envia_mail($origen, $area, $tipo, $estado, $nivel, $tecnico, $cliente, $servicio,$contacto,$fono, $descripcion){
        try {

            $msge_email = '. Ticket NO creado... Error:';

            $ticket = Ticket::create([
                        'origen_id' => $origen,
                        'area_id' => $area,
                        'tipo_id' => $tipo,
                        'usuarios_id' => Auth::user()->id,
                        'estado_id' => $estado,
                        'nivel_id' => $nivel,
                        'tecnico_id' => $tecnico,
                        'cliente_id' => $cliente,
                        'servicios_id' => $servicio,
                        'descripcion' => $descripcion,
                        'nombre_solicitante'=>$contacto,
                        'contacto_solicitante'=>$fono
                    ]);
            $msge_email = '. Ticket Creado Correctamente';

            $ticket_auditoria = TicketAuditoria::create([
                'comentario' => 'El sistema ha creado el ticket con id '.$ticket->id. '. Creación de servicio por el usuario '.Auth::user()->nombre,
                'evento_id' => 1,
                'tickets_id' => $ticket->id,
                'usuarios_id' => Auth::user()->id
            ]);

            // ENVIO DE EMAIL
            //PARA DESACTIVAR ENVIO DE EMAIL PONER variable $envio EN FALSO
            $destino_email = 'tkt-area-tecnic';
            if ($ticket->area_id == 2) $destino_email = 'tkt-area-comerc';
            if ($ticket->area_id == 3) $destino_email = 'tkt-area-logist';

            $emilios = MotivoCorreo::with('correo_usuarios.usuarios')->where('nombre', $destino_email)->first();
            $user_crea = User::find(Auth::user()->id);
            if ( isset($emilios->correo_usuarios) ) { // siempre se envia email && isset($ticket->nivel_id) && (($ticket->nivel_id) > 1 ) && isset($ticket->tecnico_id)){
                $users_ids = $emilios->correo_usuarios->pluck('usuarios_id')->toArray();
                $cc = Auth::user()->email;
                if (strlen($user_crea->email) > 5 ) {
                    $cc = $user_crea->email;
                }
                $usuarios = User::select('email')->whereIn('id', $users_ids)->get();
                Mail::to($usuarios)->cc($cc)->send(new EmailAsignaTicket($ticket, 1));  // el 1 es para tickets ... el 2 es cuando tiene OT
                if (Mail::failures()) {
                    $msge_email = ".  Ticket registrado correctamente, pero hubo error al enviar emails a persona asignada ... ";
                } else {
                    $msge_email = '. Ticket registrado correctamente. E-mail enviado a '.$usuarios->implode('email', ', ');
                }
            }

            return  $msge_email;
        } catch (\Throwable $th) {
            return $msge_email.' '.$th->getMessage();
        }
    }

}
