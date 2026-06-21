<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Calculator</title>
</head>
<body>
    <?php
        $result = '';
        $err = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $a = isset($_POST['a']) ? $_POST['a'] : '';
            $b = isset($_POST['b']) ? $_POST['b'] : '';
            $op = isset($_POST['op']) ? $_POST['op'] : '';

            if ($a === '' || $b === '' || !is_numeric($a) || !is_numeric($b)) {
                $err = 'Please enter valid numbers.';
            } else {
                $a = (float)$a;
                $b = (float)$b;
                switch ($op) {
                    case 'add':
                        $result = $a + $b;
                        break;
                    case 'sub':
                        $result = $a - $b;
                        break;
                    case 'mul':
                        $result = $a * $b;
                        break;
                    case 'div':
                        if ($b == 0) {
                            $err = 'Division by zero.';
                        } else {
                            $result = $a / $b;
                        }
                        break;
                    default:
                        $err = 'Unknown operation.';
                }
            }
        }
    ?>

    <h1>Simple PHP Calculator</h1>
    <form method="post" action="">
        <input type="text" name="a" value="<?php echo isset($_POST['a']) ? htmlspecialchars($_POST['a']) : '' ?>" placeholder="First number">
        <select name="op">
            <option value="add" <?php if(isset($_POST['op']) && $_POST['op']=='add') echo 'selected'; ?>>+</option>
            <option value="sub" <?php if(isset($_POST['op']) && $_POST['op']=='sub') echo 'selected'; ?>>-</option>
            <option value="mul" <?php if(isset($_POST['op']) && $_POST['op']=='mul') echo 'selected'; ?>>*</option>
            <option value="div" <?php if(isset($_POST['op']) && $_POST['op']=='div') echo 'selected'; ?>>/</option>
        </select>
        <input type="text" name="b" value="<?php echo isset($_POST['b']) ? htmlspecialchars($_POST['b']) : '' ?>" placeholder="Second number">
        <button type="submit">Calculate</button>
    </form>

    <?php if ($err): ?>
        <p style="color:red;"><?php echo $err; ?></p>
    <?php elseif ($result !== ''): ?>
        <p>Result: <?php echo $result; ?></p>
    <?php endif; ?>
</body>
</html>