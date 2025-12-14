<?php
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$idr=$routes[3];
switch ( $routes[2] ){
    case 1: $tbl='sales'; $name=''; $prefix='CV'; $num='sale'; break;
    case 2: $tbl='changes_returns'; $name='Cambio y/o devolución'; $prefix='CD'; $num='id'; break;
    case 3: $tbl='payments'; $name='Recibo de caja'; $prefix='RC'; $num='payment'; break;
}

$data = ControllerGeneral::ctrRecord('single', $tbl, ['id'=>$routes[3]] );
$terminal = ControllerGeneral::ctrRecord('single','terminals',['id'=>$data['terminal_id']]);

if( isset( $data['type'] )  ){
    if( (int)$data['type'] == 2 ){ $prefix=$terminal['sale_code']; }
    else if( (int)$data['pay_type'] == 2  ){ $prefix='AP'; }
}

switch( $routes[2] ){
    case 1: $total_txt=$data['total']; break;
    case 2: $total_txt=$data['difference']; break;
    case 3: $total_txt=$data['value']; break;
}

$tPay = isset($data['pay'] ) ? $data['pay'] : $data['value'] ;
$vendor = isset($data['vendor_name']) ? $data['vendor_name'] : $data['cashier_name']  ;
$txtResponse = isset($data['vendor_name']) ? 'Vendedor': 'Cajero' ;
$dataPay = $routes[2] == 2 ? $data['payment'] ?? [] : $data['payments'] ?? [] ;
$customer = ControllerGeneral::ctrRecord('single','customers', ['id'=>$data['client_id']] );

if( $routes[2] == 3 ){ $sale = ControllerGeneral::ctrRecord('single', 'sales', ['id'=>$data['sales_id']]); }

?>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');
    body { font-family: 'Roboto', sans-serif; }
    #print{ background-color: #ffffff; width: 340px; padding: 5px; font-weight: bold; font-size: 14px; }
    pre { font-family: 'Roboto', sans-serif; font-size: 14px; text-align: center; }
    .print-logo{ max-width: 50%; height: auto;}
</style>
<div id="box_print" class="bg-white">
    <div id="blqHeader">
        <div class="text-center"><img src="<?=$url.str_replace('../','',$template['logo'])?>" class="w-50" alt="logo"></div><br>
        <?php if( $prefix == 'CV' || $prefix == 'AP' || $prefix == 'RC' ):?>
            <div class="text-center text-lg"><pre><?=$template['print_header']?></pre></div>
        <?php else:?>
            <div class="text-center text-lg"><pre><?=$template['print_header_fe']?></pre></div>
        <?php endif?>
    </div>
    <div id="blqBasicData" class="pt-3">
        <div class="text-end pb-2"><?=$name?> <?=$prefix.'-'.$data[$num]?></div>
        <div class="text-left">Fecha: <?=$data['created']?></div>
        <div class="text-left"><?=$txtResponse?>: <?=$vendor?></div>
        <?php if( $routes[2] == 3 ):?>
            <div class="text-left">Venta del pago: <span class="text-bold">V-<?=(int)$sale['sale']?></span></div> 
        <?php endif?>
        <hr>
        <div>Cliente: <?=str_replace('.','',str_replace(',','',$customer['client_name']))?></div>
        <div>Correo: <?=$customer['email']?></div>
        <div>Cel: <?=$customer['phone']?></div>
    </div> <hr>
    <div id="blqTbl">
        <?php if( $routes[2] == 1 ): $products = json_decode($data['products'] ?? '[]', true); ?>
            <table class="tbl table-sm w-100">
                <thead class="text-center"><th>Producto</th><th>Talla</th><th>Valor</th><th>Cant</th><th>Total</th></thead>
                <tbody>
                    <?php foreach( $products as $key => $value ): $tot = $value['pri'] * $value['qty']; ?>
                    <tr class="text-center">
                        <td class="text-start"><?=$value['pro']?></td>
                        <td class="text-start"><?=$value['siz']?></td>
                        <td><?=number_format( $value['pri'] )?></td>
                        <td><?=$value['qty']?></td>
                        <td class="text-end"><?=number_format( $tot )?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table><hr>
            <div class="row pb-3">
                <div class="col-8 text-end ">
                    <li>Sub-total:</li><li>Dto:</li><li><li>Total:</li>
                    <?php if($data['pay_type'] == 2): ?>
                    <li>Abono:</li><li><li>Saldo:</li>
                    <?php endif ?>
                </div>
                <div class="col-4 text-end ">
                    <li><?=number_format($data['sub_total'])?></li>
                    <li><?=number_format($data['discount'])?></li>
                    <li><?=number_format($data['total'])?></li>
                    <?php if($data['pay_type'] == 2): ?>
                    <li><?=number_format($data['pay'])?></li>
                    <li><?=number_format($data['balance'])?></li>
                    <?php endif ?>
                </div>
            </div>
        <?php endif?>

        <?php if( $routes[2] == 2 ): $products_in = json_decode($data['products_in'] ?? '[]', true); ?>
            <p class="text-center">Devolución</p>
            <table class="tbl table-sm w-100">
                <thead class="text-center"><th>Producto</th><th>Talla</th><th>Valor</th><th>Cant</th><th>Total</th></thead>
                <tbody>
                    <?php foreach( $products_in as $key => $value ): $tot = $value['pri'] * $value['qty']; ?>
                    <tr class="text-center">
                        <td class="text-start"><?=$value['pro']?></td>
                        <td class="text-start"><?=$value['siz']?></td>
                        <td><?=number_format( $value['pri'] )?></td>
                        <td><?=$value['qty']?></td>
                        <td class="text-end"><?=number_format( $tot )?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table><hr>
                    <?php $products_out = json_decode($data['products_out'] ?? '[]', true); ?>
                    <p class="text-center">Cambio</p>
                    <table class="tbl table-sm w-100">
                        <thead class="text-center"><th>Producto</th><th>Valor</th><th>Cant</th><th>Total</th></thead>
                        <tbody>
                            <?php foreach( $products_out as $key => $value ): $tot = $value['pri'] * $value['qty']; ?>
                            <tr class="text-center">
                                <td class="text-start"><?=$value['pro']?></td>
                                <td><?=number_format( $value['pri'] )?></td>
                                <td><?=$value['qty']?></td>
                                <td class="text-end"><?=number_format( $tot )?></td>
                            </tr>
                    <?php endforeach; ?>
                </tbody>
            </table><hr>
            <div class="row pb-3">
                <div class="col-9 text-end ">
                    <li>Entra:</li><li>Sale:</li><li><li>Excedente:</li>
                </div>
                <div class="col-3 text-end ">
                    <li><?=number_format($data['value_in'])?></li>
                    <li><?=number_format($data['value_out'])?></li>
                    <li><?=number_format($data['difference'])?></li>
                </div>
            </div>
        <?php endif?>

        <?php if( $routes[2] == 3 ): ?>

            <div class="row">
                <div class="col-8 text-end text-lg"> Valor total:<br> Pago realizado:<br> Total pagos:<br> Saldo actual:<br> </div>
                <div class="col-4 text-end text-lg"> <?=number_format($sale['total'])?><br><span class="text-bold"><?=number_format($data['value'])?></span> <br><?=number_format($sale['pay'])?><br><?=number_format($sale['balance'])?><br> </div>
            </div><hr>
            <div class="row pb-3">
                <div class="col-8 text-end text-sm">
                    <?php $payment = json_decode( $dataPay, true ); foreach($payment as $pay) :?>
                    <li><?=$pay['form']?>:</li>
                    <?php endforeach ?>
                </div>
                <div class="col-4 text-end text-sm">
                    <?php foreach($payment as $pay) :?>
                    <li><?=$pay['value']?></li>
                    <?php endforeach ?>
                </div>
            </div>
        <?php endif?>

    </div>
    <div id="blqTxtValue" class="text-center text-sm">( Son: <?=valuesInLetters( abs($total_txt) )?> )<hr></div>
    <div id="blqQR">
        <?php if( $routes[2] == 1 && (int)$data['type'] == 2  ) :
            /* $data_fe = json_decode( $data['data_fe'], true ); */
            $qrData = json_encode([
                'numfac' => $data['sale'] ,
                'FecFac' => date("Y-m-d", strtotime($data['created'])) ,
                'HorFac' => date("H:i:s", strtotime($data['created'])) ,
                'NitFac' => 900535202,
                'DocAdq' => $data['document'] ,
                'ValFac' => $data['sub_total'] ,
                'ValIva' => 0.00 ,
                'ValOtroIm' => 0.00,
                'ValTolFac' => $data['total'] ,
                'CUFE' => 'das87686fgdfgjkb5234234bnmbmn1123321'
            ]);
            $writer = new PngWriter();
            $qrCode = new QrCode( $qrData );
            $result = $writer->write($qrCode);
            $base64 = base64_encode($result->getString());
            $qrImage = "data:image/png;base64,".$base64;
            /* $cufe = wordwrap($data_fe['stamp']['cufe'], 45, "<br />",2); */ ?>
            <div class="text-center"><img src="<?=$qrImage?>" alt="qrFE" /></div> <hr>
            <div class="text-center text-sm">
                Autorización de numeración de facturación N° <?=$terminal['resolution']?> con vigencia de <?=$terminal['d_initial']?> hasta <?=$terminal['d_end']?> <br>
                Prefijo <?=$prefix?> Desde N° <?=$terminal['n_initial']?> hasta <?=$terminal['n_end']?> <br>
                Responsable de Iva <br>
                Actividad económica: xxx <br> <br>
            </div> <hr>
        <?php endif?>
    </div>

    <div id="blqFooter">
        <?php if( $prefix == 'CV' ):?>
            <div class="text-center text-sm p-2"><?=$template['print_footer']?></div>
        <?php elseif( $prefix == 'FE' ):?>
            <div class="text-center text-sm p-2"><?=$template['print_footer_fe']?></div>
        <?php endif?>
        <div class="text-center text-sm pb-1">*Elaborado por www.apponlinecol.com*</div>
    </div>
</div>

<script> let doc='<?=$data[$num]?>', prefix='<?=$prefix?>', role='<?=$user['role']?>', time=1000 ; </script>