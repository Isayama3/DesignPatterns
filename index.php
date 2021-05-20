<?php



require __DIR__.'/vendor/autoload.php';

/** Polymorphism */
//use polymorphism\Employee ;
//use polymorphism\OrganizationSalary ;
//
//$mohamed_salary = new OrganizationSalary(4000,0.2,30,2,75,30,.1);
//$mohamed = new Employee('mohamed','Cairo','30',$mohamed_salary);
//print_r($mohamed->getSalary()->calculateSalary());


/** Relations */
/** Association */
//use DesignPatterns\Relationships\ScienceTeacher;
//use DesignPatterns\Relationships\MathTeacher;
//use DesignPatterns\Relationships\Student;
//use DesignPatterns\Relationships\Printer\Printer;
//use DesignPatterns\Relationships\Printer\HTMLPrinter;
//use DesignPatterns\Relationships\Printer\PlainTextPrinter;
//
//$mohamed = new ScienceTeacher('mohamed abdo');
//$ibrahim = new MathTeacher('ibrahim mohamed');
////$HTMLPrinter = new HTMLPrinter();
////$PlainTextPrinter = new PlainTextPrinter();
////var_dump($mohamed->sayWelcome($HTMLPrinter));
////unset($mohamed);
////$HTMLPrinter->setStringToBePrinted('This is a test string  ');
////var_dump($HTMLPrinter->printToScreen());
//
//$ahmed = new Student('ahmed');
//$ahmed->assignATempTeacher($mohamed);
//var_dump($mohamed->getName() . '|' . $mohamed->evaluateStudentHomeWork($ahmed));
//var_dump($ibrahim->getName() . '|' . $ibrahim->evaluateStudentHomeWork($ahmed));


/** Aggregation */
//use DesignPatterns\Relationships\Aggregation\Developer;
//use DesignPatterns\Relationships\Aggregation\Project;
//
//$mohamed = new Developer('Mohamed');
//$ahmed = new Developer('Ahmed');
//$ali = new Developer('Ali');
//
//$xProject = new Project('X Project',New DateTime('Now') , [$mohamed,$ahmed,$ali]);
//
//$xProject->setDeadLineTo(new DateInterval('P1M'));
//
//var_dump($xProject->showProjectInfo());

/** Composition */
//use DesignPatterns\Relationships\Composition\House;
//use DesignPatterns\Relationships\Composition\Room;
//
//$room1 = new Room('white',20);
//$room2 = new Room('red',30);
//$room3 = new Room('grey',25);
//$house = new House([$room1,$room2,$room3]);

/** Inheritance IS-A
 * Manager IS-A Employee
 */

/** Aggregation HAS-A
 * Project HAS-A Developers
 */

/** Composition PART-OF
 * Room PART-OF House
 */


/** -------------------------------------------------FactoryMethod---------------------------------------------------------- */
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Dialogs\Dialog;
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Dialogs\SystemDialog;
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Dialogs\WebDialog;
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Dialogs\MobileDialog;
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Buttons\Button;
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Buttons\SystemButton;
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Buttons\WebButton;
//use DesignPatterns\Creational\FactoryMethod\DialogExample\Buttons\UIButton;
//
//$systemDialog = new MobileDialog();
//var_dump($systemDialog->renderDialog());



/** --------------------------------------------------Builder--------------------------------------------------------------- */
//use DesignPatterns\Creational\Builder\Director\Director;
//use DesignPatterns\Creational\Builder\Builders\ComputerCsBuilder;
//
//$director = new Director(new ComputerCsBuilder());
//$computer = $director->makeComputer();
//var_dump($computer);
//
//$director->changeBuilder(new \DesignPatterns\Creational\Builder\Builders\ComputerXLBuilder());
//$computer = $director->makeComputer();
//var_dump($computer);



/** ------------------------------------------------------Prototype---------------------------------------------------------*/
//use DesignPatterns\Creational\Prototype\Employee\Address;
//use DesignPatterns\Creational\Prototype\Employee\EmployeePrototype;
//use DesignPatterns\Creational\Prototype\Employee\Privileges\Privileges;
//use DesignPatterns\Creational\Prototype\Employee\Privileges\Types\NetworkPrivilege;
//use DesignPatterns\Creational\Prototype\Employee\Privileges\Types\ServerRoomPrivilege;
//use DesignPatterns\Creational\Prototype\Employee\Privileges\Types\WebProjectPrivilege;
//use DesignPatterns\Creational\Prototype\Employee\ProfileData;
//use DesignPatterns\Creational\Prototype\Employee\Salary;
//
//$mohamed =new EmployeePrototype(
//    new ProfileData(
//        'Mohammed',
//        38,
//        new Address(
//            50.111,
//            54.2223,
//            'saad zaglol',
//            'mansoura',
//            'egypt',
//            10,
//            11345
//        ),
//        '01066436323',
//        01066436322,
//        'slack account',
//    ),
//    new Salary(
//        3000,
//        .2,
//        .1
//    ),
//    new Privileges(
//        [
//            new NetworkPrivilege(),
//            new ServerRoomPrivilege()
//        ]
//    )
//);
//
//$mohamed->getPrivileges()->addPrivileges(new WebProjectPrivilege());
//var_dump($mohamed->getSalary()->getTax());
//
//$ahmed= clone $mohamed;
//
//$ahmed->getSalary()->setTax(1200);
//var_dump($ahmed->getSalary()->getTax());


/** ------------------------------------------------------Abstract Factory---------------------------------------------------------*/

//use DesignPatterns\Creational\AbstractFactory\FormAbstractFactory\MobileForm\MobileFormFactory;
//use DesignPatterns\Creational\AbstractFactory\FormAbstractFactory\WebForm\WebFormFactory;
//use DesignPatterns\Creational\AbstractFactory\FormAbstractFactory\GUIClient;
//
//$client = new GUIClient(new WebFormFactory());
//var_dump($client->createForm());
//$client = new GUIClient(new MobileFormFactory());
//var_dump($client->createForm());
//

/** ----------------------------------------------------------Singleton-------------------------------------------------------------*/
//use DesignPatterns\Creational\Singleton\AppSettings;
//$settings = AppSettings::getInstance();
//print_r($settings::getConfig('Database')['portNumber']);
////$settings2 = AppSettings::getInstance();
////print_r($settings2::getConfig('Cache')['portNumber']);
//$settings2 = clone $settings;


/** ------------------------------------------------------------Adapter--------------------------------------------------------------*/
//use structural\Adapter\SMSAdapter\Adaptors\ABCSMSClientAdaptor;
//use structural\Adapter\SMSAdapter\Messages\SMSMessage;
//use structural\Adapter\SMSAdapter\MonkeySMSClient;
//
//$message = new SMSMessage('this is first message','2436323');
//$message2 = new SMSMessage('this is second message','201066436323');
//$message3 = new SMSMessage('this is third message','206323');
//$message4 = new SMSMessage('this is forth message','201066436323');
//
////$client = new MonkeySMSClient([$message,$message2,$message3]);
//$client = new ABCSMSClientAdaptor([$message,$message2,$message3]);
//
//$client->addMessage($message4);
//
//$client->filterNumbers();
//$client->send();
//var_dump($client->getDeliveryStatus());


/** ------------------------------------------------------------Bridge--------------------------------------------------------------*/
//use structural\Bridge\Grades\Grade1Report;
//use structural\Bridge\Grades\Grade2Report;
//use structural\Bridge\Reports\HtmlReport;
//use structural\Bridge\Reports\XMLReport;
//use structural\Bridge\Reports\PlainTextReport;
//
//$report1 = new Grade1Report(new HtmlReport());
//echo $report1->showReport();
//
//$report1->setReport(new XMLReport());
//echo $report1->showReport();
//
//$report2 = new Grade2Report(new HtmlReport());
//echo $report2->showReport();



/** ------------------------------------------------------------Facade--------------------------------------------------------------*/
//use structural\Facade\FileConverter\CorruptedFileException;
//use structural\Facade\FileConverter\FileConverterFacade;
//try {
//    $converter = new FileConverterFacade('.mp4');
//    $converter->convert();
//}catch (CorruptedFileException $e)
//{
//    echo $e->getMessage();
//}



/** ------------------------------------------------------------Decorator--------------------------------------------------------------*/
//use structural\Decorator\Decorators\SMSNotifierDecorator;
//use structural\Decorator\Decorators\WhatsAppNotifierDecorator;
//use structural\Decorator\EmailNotifier;
//
//$notifier = new EmailNotifier('ahmed@yahoo.com');  // this is my main object
//$smsNotificationEnabled = true;
//$whatsAppNotificationEnabled = true;
//if ($smsNotificationEnabled)
//{
//    $notifier = new SMSNotifierDecorator($notifier , '01000000000');    // this is decorated object which i want to implement with main object
//}
//
//if ($whatsAppNotificationEnabled)
//{
//    $notifier = new WhatsAppNotifierDecorator($notifier,'010111111111');    // this is decorated object which i want to implement with main object
//}
//
//$notifier->notify();



/** ------------------------------------------------------------Proxy--------------------------------------------------------------*/
//use structural\Proxy\RouterInterface\Clients\Application1;
//use structural\Proxy\RouterInterface\Clients\Application2;
//use structural\Proxy\RouterInterface\RouterProxy;
//use structural\Proxy\RouterInterface\RouterFactory;
//
//$acl = ['APP_1','APP_3','APP_4'];
//
//$app1 = new Application1(new DateTime('now'));
//$app2 = new Application2();
//
//$router = new RouterProxy(
//    RouterFactory::createRouter(),
//    $acl,
//    $app2
//);
//if ($router->resolve('https://www.google.com')){
//    $router->stream();
//}



/** ------------------------------------------------------------Composite--------------------------------------------------------------*/
//use structural\Composite\DTOs\DataModelsDTO\OrderDTO;
//use structural\Composite\DTOs\DataModelsDTO\OrderOwnerDTO;
//use structural\Composite\DTOs\DataModelsDTO\AddressDTO;
//use structural\Composite\DTOs\DataModelsDTO\PurchaseBill;
//
//// purchaseDto -> OrderDto -> OwnerDto -> AddressDto
//$address1 = new AddressDTO('10','3','20202');
//$address2 = new AddressDTO('11','4','20203');
//$address3 = new AddressDTO('12','5','20204');
//
//$mohamed = new OrderOwnerDTO('mohamed khaled',$address1);
//$ahmed   = new OrderOwnerDTO('ahmed ali',$address2);
//$ali     = new OrderOwnerDTO('ali ibrahim',$address3);
//
//$order1 = new OrderDTO($mohamed,new DateTime('now'),300,'30');
//$order2 = new OrderDTO($ahmed,new DateTime('now'),300,'30');
//$order3 = new OrderDTO($ali,new DateTime('now'),300,'30');
//
//$bill = new PurchaseBill([$order1]);
//echo $bill;
//$bill->addOrder($order2);
//echo $bill;



/** ------------------------------------------------------------Flyweight--------------------------------------------------------------*/
//use structural\Flyweight\GameBoard\GameTileBorder;
//use structural\Flyweight\GameBoard\GameBoard;
//use structural\Flyweight\GameBoard\GameTileColor;
//use structural\Flyweight\GameBoard\GameTileFactory;
//use structural\Flyweight\GameBoard\GameTileLevel;
//
//$board = new GameBoard();
//$borderTile1 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_GREEN,
//    '100x100',
//    GameTileLevel::TILE_LEVEL_BEGINNER
//);
//$borderTile2 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_GREEN,
//    '100x100',
//    GameTileLevel::TILE_LEVEL_BEGINNER
//);
//$borderTile3 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_GREEN,
//    '100x100',
//    GameTileLevel::TILE_LEVEL_INTERMEDIATE
//);
//$borderTile4 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_GREEN,
//    '100x100',
//    GameTileLevel::TILE_LEVEL_INTERMEDIATE
//);
//$borderTile5 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_BLUE,
//    '200x200',
//    GameTileLevel::TILE_LEVEL_EXPERT
//);
//$borderTile6 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_BROWN,
//    '150x150',
//    GameTileLevel::TILE_LEVEL_BEGINNER
//);
//$borderTile7 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_RED,
//    '300x300',
//    GameTileLevel::TILE_LEVEL_INTERMEDIATE
//);
//$borderTile8 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_RED,
//    '300x300',
//    GameTileLevel::TILE_LEVEL_INTERMEDIATE
//);
//$borderTile9 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_RED,
//    '300x300',
//    GameTileLevel::TILE_LEVEL_EXPERT
//);
//$borderTile10 = new GameTileBorder(
//    'dashed',
//    'thick',
//    GameTileColor::TILE_COLOR_RED,
//    '300x300',
//    GameTileLevel::TILE_LEVEL_EXPERT
//);
//$board->addTile($borderTile1);
//$board->addTile($borderTile2);
//$board->addTile($borderTile3);
//$board->addTile($borderTile4);
//$board->addTile($borderTile5);
//$board->addTile($borderTile6);
//$board->addTile($borderTile7);
//$board->addTile($borderTile8);
//$board->addTile($borderTile9);
//$board->addTile($borderTile10);
//
//GameTileFactory::getTiles();



/** ------------------------------------------------------------Chain of responsibility--------------------------------------------------------------*/

use behavioral\ChainOFResponsibility\Order\Exceptions\NoLoyaltyUserException;
use behavioral\ChainOFResponsibility\Order\Exceptions\NoProductAvailableException;
use behavioral\ChainOFResponsibility\Order\Exceptions\NoShipmentAvailableException;
use behavioral\ChainOFResponsibility\Order\Handlers\LoyaltyHandler;
use behavioral\ChainOFResponsibility\Order\Handlers\ProductAvailabilityHandler;
use behavioral\ChainOFResponsibility\Order\Handlers\ShipmentHandler;
use behavioral\ChainOFResponsibility\Order\Handlers\OrderHandler;
use behavioral\ChainOFResponsibility\Order\User;
use behavioral\ChainOFResponsibility\Order\Product;
use behavioral\ChainOFResponsibility\Order\Order;

$user = new User('USR-100','Mohamed Abdoh');
$product = new Product('PRD-1','Lenovo');
$order = new Order($user,$product,new DateTime("2020-07-28"));

$loyaltyHandler = new LoyaltyHandler();
$loyaltyHandler
    ->setNextHandler(new ProductAvailabilityHandler())
    ->setNextHandler(new ShipmentHandler)
    ->setNextHandler(new OrderHandler());

try {
    $loyaltyHandler->handle($order);
} catch (NoLoyaltyUserException $e) {
    echo $e->getMessage();
}catch (NoProductAvailableException $e) {
    echo $e->getMessage();
}catch (NoShipmentAvailableException $e) {
    echo $e->getMessage();
}
?>