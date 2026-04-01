<?php 

return [
    '/'=> add_controller('index'),
    '/about'=> add_controller('about'),
    '/contact'=>add_controller('contact'),
    '/blog'=>add_controller('blog'),
    '/services'=>add_controller('services/index'),
    '/services/refrigerator-repair'=>add_controller('services/refrigerator-repair')
];