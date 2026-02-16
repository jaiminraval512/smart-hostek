<?php
if (!function_exists('get_users_table_columns')) {
    function get_users_table_columns($cnn)
    {
        static $columns = null;
        if ($columns !== null) {
            return $columns;
        }

        $columns = [];
        $res = mysqli_query($cnn, "SHOW COLUMNS FROM users");
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $columns[] = $row['Field'];
            }
        }
        return $columns;
    }
}

if (!function_exists('users_col')) {
    function users_col($cnn, array $preferred, $fallback)
    {
        $cols = get_users_table_columns($cnn);
        foreach ($preferred as $name) {
            if (in_array($name, $cols, true)) {
                return $name;
            }
        }
        return $fallback;
    }
}

