<?php

	$config = array(
        'signup' => array(
                array(
                        'field' => 'username',
                        'label' => 'Username',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'password',
                        'label' => 'Password',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'email',
                        'label' => 'Email',
                        'rules' => 'trim|required|valid_email|is_unique[tbl_users.email]'
                ),
                array(
                        'field' => 'user_type',
                        'label' => 'Type',
                        'rules' => 'trim|required'
                )
               
        ),
        'login' => array(
                array(
                        'field' => 'email',
                        'label' => 'EmailAddress',
                        'rules' => 'trim|required|valid_email'
                ),
                array(
                        'field' => 'password',
                        'label' => 'password',
                        'rules' => 'trim|required'
                )
                
        ),
        'consumer_profile' => array(
                array(
                        'field' => 'fname',
                        'label' => 'FirstName',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'lname',
                        'label' => 'LastName',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'city',
                        'label' => 'City',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'state',
                        'label' => 'State',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'country',
                        'label' => 'Country',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'phone',
                        'label' => 'Phone',
                        'rules' => 'trim|required|regex_match[/^[0-9]{10}$/]'
                ),
                array(
                        'field' => 'address',
                        'label' => 'Address',
                        'rules' => 'trim|required'
                )
        ),
        'business_profile' => array(
                array(
                        'field' => 'fname',
                        'label' => 'FirstName',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'lname',
                        'label' => 'LastName',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'city',
                        'label' => 'City',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'state',
                        'label' => 'State',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'country',
                        'label' => 'Country',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'phone',
                        'label' => 'Phone',
                        'rules' => 'trim|required|regex_match[/^[0-9]{10}$/]'
                ),
                array(
                        'field' => 'address',
                        'label' => 'Address',
                        'rules' => 'trim|required'
                ),
                array(
                        'field' => 'ein',
                        'label' => 'Ein Number',
                        'rules' => 'trim|required'
                )
        )
);

?>