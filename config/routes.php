<?php
// Définition des routes de l'application

return [
    // Routes publiques
    '' => 'HomeController@index',
    'accueil' => 'HomeController@index',
    'a-propos' => 'HomeController@about',
    'conditions-generales' => 'HomeController@conditionsGenerales',
    'politique-de-confidentialite' => 'HomeController@politiqueConfidentialite',
    'charte' => 'HomeController@charte',
    'faq' => 'HomeController@faq',
    'conditions-parrainage' => 'HomeController@conditionsParrainage',
    'destinations' => 'DestinationsController@index',
    'destination' => 'DestinationsController@show',
    'categorie' => 'DestinationsController@category',
    'collections' => 'CollectionsController@index',
    'collection' => 'CollectionsController@show',
    'contact' => 'HomeController@contact',
    
    // Routes d'authentification
    'inscription' => 'AuthController@register',
    'connexion' => 'AuthController@login',
    'deconnexion' => 'AuthController@logout',
    'mot-de-passe-oublie' => 'AuthController@forgotPassword',
    
    // Routes protégées (nécessitent une connexion)
    'dashboard' => 'DashboardController@index',
    'mon-profil' => 'DashboardController@profile',
    'mes-voyages' => 'DashboardController@myTrips',
    'mes-favoris' => 'DashboardController@favorites',
    'mes-discussions' => 'DiscussionsController@index',
    'discussions' => 'DiscussionsController@show',
    'mes-reservations' => 'DashboardController@reservations',
    'reservation-details' => 'DashboardController@reservationDetails',
    'parametres' => 'DashboardController@settings',
    'mes-alertes' => 'DashboardController@alerts',
    'mes-avoirs' => 'DashboardController@credits',
    'mes-cartes-cadeaux' => 'DashboardController@giftCards',
    'inviter-mes-amies' => 'DashboardController@inviteFriends',
    
    // Routes de réservation
    'reservation' => 'ReservationController@create',
    'reservation/save-step' => 'ReservationController@saveStep',
    'reservation/confirm' => 'ReservationController@confirm',
    
    // Routes API
    'api/flights' => 'ApiController@flights',
    'api/favorites' => 'ApiController@favorites',
    'api/favorites/toggle' => 'ApiController@toggleFavorite',
    'api/countries' => 'ApiController@countries',
    
    // Routes Admin
    'admin/login' => 'AdminController@login',
    'admin/logout' => 'AdminController@logout',
    'admin' => 'AdminController@index',
    'admin/users' => 'AdminController@users',
    'admin/user-details' => 'AdminController@userDetails',
    'admin/trips' => 'AdminController@trips',
    'admin/trip-form' => 'AdminController@tripForm',
    'admin/trip-delete' => 'AdminController@deleteTrip',
    'admin/flights' => 'AdminController@flights',
    'admin/flight-delete' => 'AdminController@deleteFlight',
    'admin/flight-delete-ajax' => 'AdminController@deleteFlightAjax',
    'admin/departures' => 'AdminController@departures',
    'admin/departure-delete' => 'AdminController@deleteDeparture',
    'admin/departure-delete-ajax' => 'AdminController@deleteDepartureAjax',
    'admin/departure-add' => 'AdminController@addDeparture',
    'admin/departure-update' => 'AdminController@updateDeparture',
    'admin/flight-add' => 'AdminController@addFlight',
    'admin/flight-update' => 'AdminController@updateFlight',
    'admin/flight-update-ajax' => 'AdminController@updateFlightAjax',
    'admin/trip-save-flights' => 'AdminController@saveTripFlightsAjax',
    'admin/insurance-save' => 'InsuranceController@save',
    'admin/reservations' => 'AdminController@reservations',
    'admin/reservation-update-status' => 'AdminController@updateReservationStatus',
    'admin/categories' => 'AdminController@categories',
    'admin/category-form' => 'AdminController@categoryForm',
    'admin/category-delete' => 'AdminController@deleteCategory',
    'admin/continents' => 'AdminController@continents',
    'admin/countries' => 'AdminController@countries',
    'admin/collections' => 'AdminController@collections',
    'admin/settings' => 'AdminController@settings',
    'admin/alerts' => 'AdminController@alerts',
    'admin/credits' => 'AdminController@credits',
    'admin/gift-cards' => 'AdminController@giftCards',
    'admin/referrals' => 'AdminController@referrals',
];

