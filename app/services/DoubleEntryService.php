<?php

namespace App\services;

use App\Models\JournalEntry;

class DoubleEntryService
{

    public static function post_transaction($date, $debit, $credit, $amount, $memo, $borrower_id = null, $relation_id = null, $reference=null){

       $document_no = date('ymdhms').rand(1000,9999);

        JournalEntry::create([
            'document_no' => $document_no,
            'borrower_id' => $borrower_id,
            'value_date' => $date,
            'debit' => $amount,
            'credit' => 0,
            'account_id' =>$debit,
            'description' => $memo,
            'relation_id' => $relation_id,
            'reference_no' => $reference,
        ]);

        JournalEntry::create([
            'document_no' => $document_no,
            'borrower_id' => $borrower_id,
            'value_date' => $date,
            'debit' => 0,
            'credit' => $amount,
            'account_id' =>$credit,
            'description' => $memo,
            'relation_id' => $relation_id,
            'reference_no' => $reference,
        ]);

        return $document_no;

    }

}
