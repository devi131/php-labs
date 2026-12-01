<?php 

$name = 'devi';

if (strlen($name) > 4) {
    print("$name is a long name\n");
} else {
    print("$name is a short name\n");
}

$laundryWeightKg = 8;

if (strlen($name) < 9) {
    print("$laundryWeightKg kg of laundry fits in regular machine.\n");
} else {
    print("$laundryWeightKg kg of laundry fits in medium to large machines.\n");
}

$favcolor = "";

switch ($favcolor) {
    case "bus":
        print "beep beep\n";
        break;
    case "train":
        print "Runs on tracks\n";
        break;
    case "car":
        print "Has at least three wheels\n";
        break;
    case "helicopter":
        print "Can fly\n";
        break;
    case "bicycle":
        print "You never forget once you've learned\n";
        break;
    default:
        print "You've chosen the road less traveled\n";
        break;
}

$login = readline("Login: ");
$password = readline("Password: ");

if ($login == "devi" and $password == "1234") {
    print "You logged in successfully!\n";
} else {
    print "Inalid credendtials, please try again :(\n";
}    