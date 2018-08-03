<?php

namespace Czone\HealthCare;
class HealthCareConstants
{
            const PERM_HOSPITALS_DOCTORS_CONFIGURE = 'hospitals_doctors.configure';

            const PERM_HOSPITALS_DOCTORS_CREATE = 'hospitals_doctors.create';
        
            const PERM_HOSPITALS_DOCTORS_UPDATE  =   'hospitals_doctors.update';
            const PERM_HOSPITALS_DOCTORS_DELETE  =   'hospitals_doctors.delete';
            const PERM_HOSPITALS_DOCTORS_VIEW    =   'hospitals_doctors.view';
            
            const PERM_HOSPITALS_SPECIALITIES_CONFIGURE = 'hospitals_specialities.configure';

            const PERM_HOSPITALS_SPECIALITIES_CREATE = 'hospitals_specialities.create';
        
            const PERM_HOSPITALS_SPECIALITIES_UPDATE  =   'hospitals_specialities.update';
            const PERM_HOSPITALS_SPECIALITIES_DELETE  =   'hospitals_specialities.delete';
            const PERM_HOSPITALS_SPECIALITIES_VIEW    =   'hospitals_specialities.view';
            
            const PERM_HOSPITALS_CONFIGURE = 'hospitals.configure';

            const PERM_HOSPITALS_CREATE = 'hospitals.create';
        
            const PERM_HOSPITALS_UPDATE  =   'hospitals.update';
            const PERM_HOSPITALS_DELETE  =   'hospitals.delete';
            const PERM_HOSPITALS_VIEW    =   'hospitals.view';
            
            const PERM_DOCTORS_SPECIALITIES_CONFIGURE = 'doctors_specialities.configure';

            const PERM_DOCTORS_SPECIALITIES_CREATE = 'doctors_specialities.create';
        
            const PERM_DOCTORS_SPECIALITIES_UPDATE  =   'doctors_specialities.update';
            const PERM_DOCTORS_SPECIALITIES_DELETE  =   'doctors_specialities.delete';
            const PERM_DOCTORS_SPECIALITIES_VIEW    =   'doctors_specialities.view';
            

            const PERM_DOCTORS_CONFIGURE = 'doctors.configure';

            const PERM_DOCTORS_CREATE = 'doctors.create';
        
            const PERM_DOCTORS_UPDATE  =   'doctors.update';
            const PERM_DOCTORS_DELETE  =   'doctors.delete';
            const PERM_DOCTORS_VIEW    =   'doctors.view';
            
            const PERM_SPECIALITIES_CONFIGURE = 'specialities.configure';

            const PERM_SPECIALITIES_CREATE = 'specialities.create';
        
            const PERM_SPECIALITIES_UPDATE  =   'specialities.update';
            const PERM_SPECIALITIES_DELETE  =   'specialities.delete';
            const PERM_SPECIALITIES_VIEW    =   'specialities.view';
            
        public static function getPermissions()
	    {
		return [
            self::PERM_HOSPITALS_DOCTORS_CREATE  =>  'Create new hospitals_doctors',
			self::PERM_HOSPITALS_DOCTORS_UPDATE  =>  'Edit hospitals_doctors',
			self::PERM_HOSPITALS_DOCTORS_DELETE  =>  'Delete hospitals_doctors',
			self::PERM_HOSPITALS_DOCTORS_VIEW    =>  'View hospitals_doctors',
			
            self::PERM_HOSPITALS_SPECIALITIES_CREATE  =>  'Create new hospitals_specialities',
			self::PERM_HOSPITALS_SPECIALITIES_UPDATE  =>  'Edit hospitals_specialities',
			self::PERM_HOSPITALS_SPECIALITIES_DELETE  =>  'Delete hospitals_specialities',
			self::PERM_HOSPITALS_SPECIALITIES_VIEW    =>  'View hospitals_specialities',
			
            self::PERM_HOSPITALS_CREATE  =>  'Create new hospitals',
			self::PERM_HOSPITALS_UPDATE  =>  'Edit hospitals',
			self::PERM_HOSPITALS_DELETE  =>  'Delete hospitals',
			self::PERM_HOSPITALS_VIEW    =>  'View hospitals',
			
            self::PERM_DOCTORS_SPECIALITIES_CREATE  =>  'Create new doctors_specialities',
			self::PERM_DOCTORS_SPECIALITIES_UPDATE  =>  'Edit doctors_specialities',
			self::PERM_DOCTORS_SPECIALITIES_DELETE  =>  'Delete doctors_specialities',
			self::PERM_DOCTORS_SPECIALITIES_VIEW    =>  'View doctors_specialities',
			
            self::PERM_HOSPITALS_DOCTORS_CREATE  =>  'Create new hospitals_doctors',
			self::PERM_HOSPITALS_DOCTORS_UPDATE  =>  'Edit hospitals_doctors',
			self::PERM_HOSPITALS_DOCTORS_DELETE  =>  'Delete hospitals_doctors',
			self::PERM_HOSPITALS_DOCTORS_VIEW    =>  'View hospitals_doctors',
			
            self::PERM_DOCTORS_CREATE  =>  'Create new doctors',
			self::PERM_DOCTORS_UPDATE  =>  'Edit doctors',
			self::PERM_DOCTORS_DELETE  =>  'Delete doctors',
			self::PERM_DOCTORS_VIEW    =>  'View doctors',
			
            self::PERM_SPECIALITIES_CREATE  =>  'Create new specialities',
			self::PERM_SPECIALITIES_UPDATE  =>  'Edit specialities',
			self::PERM_SPECIALITIES_DELETE  =>  'Delete specialities',
			self::PERM_SPECIALITIES_VIEW    =>  'View specialities',
			
        ];
    }  
        
}  
        