<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>LitteCafe - Receipt</title>
    <style>
      
.clearfix:after {
  content: "";
  display: table;
  clear: both;
}

a {
  color: #0087C3;
  text-decoration: none;
}

body {
  margin: auto;
  padding: 20px;
  position: relative;
  width: 21cm;  
  height: 29.7cm; 
  color: #555555;
  background: #FFFFFF; 
  font-family: Arial, sans-serif; 
  font-size: 14px; 
  font-family: SourceSansPro;

}

header {
  padding: 10px 0;
  margin-bottom: 20px;
  border-bottom: 1px solid #AAAAAA;
}

#logo {
  float: left;
  margin-top: 8px;
}

#logo img {
  height: 70px;
}

#company {
  margin: auto;
  width: 100%;
  padding: 10px;
  text-align: left;
}


#details {
  margin-bottom: 50px;
}

#client {
  padding-left: 6px;
  border-left: 6px solid #0087C3;
  float: left;
}

#client .to {
  color: #777777;
}

h2.name {
  font-size: 1.4em;
  font-weight: normal;
  margin: 0;
}

#invoice {
  float: right;
  text-align: right;
}

#invoice h1 {
  color: #0087C3;
  font-size: 2.4em;
  line-height: 1em;
  font-weight: normal;
  margin: 0  0 10px 0;
}

#invoice .date {
  font-size: 1.1em;
  color: #777777;
}

table {
  width: 100%;
  border-collapse: collapse;
  border-spacing: 0;
  margin-bottom: 20px;
}

table th,
table td {
  padding: 20px;
  background: #EEEEEE;
  text-align: center;
  border-bottom: 1px solid #FFFFFF;
}

table th {
  white-space: nowrap;        
  font-weight: normal;
}

table td {
  text-align: right;
}

table td h3{
  color: #57B223;
  font-size: 1.2em;
  font-weight: normal;
  margin: 0 0 0.2em 0;
}

table .no {
  color: #FFFFFF;
  font-size: 1.6em;
  font-style: bold;
  background: #57B223;
}

table .desc {
  text-align: left;
}

table .unit {
  background: #DDDDDD;
}

table .qty {
}

table .total {
  background: #57B223;
  color: #FFFFFF;
}

table td.unit,
table td.qty,
table td.total {
  font-size: 1.2em;
}

table tbody tr:last-child td {
  border: none;
}

table tfoot td {
  padding: 10px 20px;
  background: #FFFFFF;
  border-bottom: none;
  font-size: 1.2em;
  white-space: nowrap; 
  border-top: 1px solid #AAAAAA; 
}

table tfoot tr:first-child td {
  border-top: none; 
}

table tfoot tr:last-child td {
  color: #57B223;
  font-size: 1.4em;
  border-top: 1px solid #57B223; 

}

table tfoot tr td:first-child {
  border: none;
}

#thanks{
  font-size: 2em;
  margin-bottom: 50px;
}

#notices{
  padding-left: 6px;
  border-left: 6px solid #0087C3;  
}

#notices .notice {
  font-size: 1.2em;
}

footer {
  color: #777777;
  width: 100%;
  height: 30px;
  position: absolute;
  bottom: 0;
  border-top: 1px solid #AAAAAA;
  padding: 8px 0;
  text-align: center;
}

    </style>
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        
      </div>
      <div id="company">
        <h2 class="name">LitteCafe</h2>
        <div>Mumbai, India</div>
        <div>9833933628</div>
        <div><a href="mailto:support@littecafe.in">support@littecafe.in</a></div>
      </div>
      </div>
    </header>
    <main>
       <?php

            foreach($details as $v){
                $order = $v->order;
                $final_bill = $v->amount;
                $order_id = $v->order_id;
                $date_of_order = $v->date_of_order;
                $payment_status = $v->payment_status;
                $payment_type_id = $v->payment_type_id;
                $name = $v->fname. " ".$v->lname;
                $mobno = $v->mob_no;
                $email_id = $v->email_id;


                $d = json_decode($order);
            }
        ?>
      <div id="details" class="clearfix">
        <div id="client">
          <div class="to">INVOICE TO:</div>
          <h2 class="name"><?php echo $name; ?></h2>
          <div class="address"><?php echo $mobno; ?></div>
          <div class="email"><a href="mailto:<?php echo $email_id; ?>"><?php echo $email_id; ?></a></div>
        </div>
        <div id="invoice">
          <h1>INVOICE # <?php echo $order_id; ?></h1>
          <div class="date">Date of Invoice: <?php echo $date_of_order; ?></div>
        </div>
      </div>
      <table border="0" cellspacing="0" cellpadding="0">
        <thead>
          <tr>
            <th class="no">#</th>
            <th class="desc">DESCRIPTION</th>
            <th class="unit">UNIT PRICE</th>
            <th class="qty">QUANTITY</th>
            <th class="total">TOTAL</th>
          </tr>
        </thead>
        <tbody>

          <?php 
              $i = 0;
            foreach($d as $value){  
              $i++;
          ?>   
          <tr>
            <td class="no"><?php echo $i; ?></td>
            <td class="desc"><?php echo $value->menu_item_name; ?></td>
            <td class="unit"><?php echo $value->quantity; ?></td>
            <td class="qty"><?php echo $value->price; ?></td>
            <td class="total"><?php echo $value->price * $value->quantity; ?></td>
          </tr>
         <?php } ?>
        </tbody>
        <tfoot>
         <!--  <tr>
            <td colspan="2"></td>
            <td colspan="2">SUBTOTAL</td>
            <td><?php echo $final_bill; ?></td>
          </tr> -->
         <!--  <tr>
            <td colspan="2"></td>
            <td colspan="2">TAX 25%</td>
            <td>0</td>
          </tr> -->
          <tr>
            <td colspan="2"></td>
            <td colspan="2"><h1>GRAND TOTAL</h1></td>
            <td><h1><?php echo $final_bill; ?></h1></td>
          </tr>
        </tfoot>
      </table>
      <div id="thanks">Thank you!</div>
      <div id="notices">
        <div class="notice">On behalf of LitteCafe, we wanted to say thank you for your purchase. We’re so lucky to have customers like you!</div>
      </div>
    </main>
    <footer>
      Invoice was created on a computer and is valid without the signature and seal.
    </footer>
  </body>
</html>