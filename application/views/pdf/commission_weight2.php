<?php
// Compatibilite PHP 8 (Bloc 02) : initialisations implicites en PHP 7, obligatoires en PHP 8
isset($c) OR $c = 0;
?><?php
$content = "
<style>
table {
border-collapse: collapse;
font-size:12px;
}

table {
border: 1px solid black;
padding:3px;
}
 th, td {
border: 1px solid black;
padding:3px;
}
.color{
background-color:#F5F5F5;
}
.color2{
background-color:#B0C4DE;
font-weight: bold;
}
.span1{
font-size: 25px;
font-weight: bold;
font-style: italic;
}
/* Largeurs en mm : le tableau doit tenir dans la page Letter portrait (Dest et REMARKS passent a la ligne) */
.width9{ width: 100px; }
.width90{ width: 90px; }
.width10{ width: 24mm; }
.width101{ width: 17mm; }
.width_dest{ width: 34mm; }
.width102{ width: 38mm; }
.padding1{
  padding-left: 190px;
}
.span2{
font-size: 15px;
font-weight: bold;
font-style: italic;
text-align: center;
}
.p3{
font-size: 15px;
font-weight: bold;
font-style: italic;
}
.size_txt{
font-size: 15px;

}
</style>
<page backtop=\"5mm\" backbottom=\"5mm\" backleft=\"10mm\" backright=\"2mm\" footer=\"page\">
<span class='span1'>MESDHASA</span><br/>
<span class='span2'>COMMISSION ON WEIGHT CHARGES (Outbound)</span><br/>
<span  class='span2'><p>".dateVersChainetext($this->uri->segment(3))." au ".dateVersChainetext($this->uri->segment(4))."<br/><br/> </p></span>
<table>
<thead>
<tr>
<th  align='center'></th>
<th align='center' class='width10'>Date</th>
<th align='center' class='width10'>AWB #</th>
<th align='center' class='width_dest'>Dest</th>
<th align='center' class='width101'>Wt/Ch</th>
<th align='center' class='width101'>".$this->uri->segment(5)."%</th>
<th align='center' class='width102'>REMARKS</th>
</tr>
</thead>
<tbody>";

$i = 0;foreach($lessegments as $rs){$i++;
  if($rs->void=="1"){
  }else{
    if ($rs->gross_weight > round($rs->totalvolum)){
      $weight=$rs->rate_Charge*$rs->gross_weight;
     } 
     if ($rs->gross_weight < round($rs->totalvolum)){
      $weight=$rs->rate_Charge*$rs->totalvolum;
       } 

  
  $b=($weight*trim($this->uri->segment(5))/100);
  $c+=$b;

$content .= "<tr  class=\"color\" >
<td  align='center'>".$i."</td>
<td align='center' >". dateVersChainetext($rs->date)."</td>
<td align='center'>".$rs->awb_number."</td>
<td align='center'>".$rs->route_to1."</td>
<td align='center'>$".round($weight,2)."</td>
<td align='center'>$".round($b,2)."</td>
<td align='center'>".$rs->remarque2."</td>

</tr>";
} 
}
$content .= "<tr  class=\"color\" >
<td  class='color2' colspan='3' align='center'>TOTAL</td>
<td class=\"color2 padding1\" colspan='4' align='left>$".round($c,2)."</td>
</tr>";
$content .= "</tbody>
</table>
</page>";
$html2pdf = new HTML2PDF('P','Letter','fr', false, 'ISO-8859-15');
$html2pdf->WriteHTML($content);
$html2pdf->Output();
?>
