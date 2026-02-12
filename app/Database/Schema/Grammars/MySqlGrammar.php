<?php

namespace App\Database\Schema\Grammars;

use Illuminate\Database\Schema\Grammars\MySqlGrammar as BaseMySqlGrammar;

/**
 * MySQL Schema Grammar yang kompatibel dengan MySQL/MariaDB lama.
 * Kolom generation_expression ada di INFORMATION_SCHEMA.COLUMNS sejak MySQL 5.7.6 / MariaDB 10.2.2.
 * Versi lebih lama akan error "unknown column 'generation_expression' in field list".
 */
class MySqlGrammar extends BaseMySqlGrammar
{
    /**
     * Compile the query to determine the columns.
     * Menggunakan NULL as expression agar kompatibel dengan server yang tidak punya kolom generation_expression.
     *
     * @param  string|null  $schema
     * @param  string  $table
     * @return string
     */
    public function compileColumns($schema, $table)
    {
        return sprintf(
            'select column_name as `name`, data_type as `type_name`, column_type as `type`, '
            .'collation_name as `collation`, is_nullable as `nullable`, '
            .'column_default as `default`, column_comment as `comment`, '
            .'NULL as `expression`, extra as `extra` '
            .'from information_schema.columns where table_schema = %s and table_name = %s '
            .'order by ordinal_position asc',
            $schema ? $this->quoteString($schema) : 'schema()',
            $this->quoteString($table)
        );
    }
}
