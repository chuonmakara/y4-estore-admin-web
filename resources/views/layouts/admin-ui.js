(function () {
    'use strict';

    var translations = {
        'Workspace': 'កន្លែងធ្វើការ',
        'Preferences': 'ចំណូលចិត្ត',
        'Dashboard': 'ផ្ទាំងគ្រប់គ្រង',
        'Orders': 'ការបញ្ជាទិញ',
        'Products': 'ផលិតផល',
        'Customers': 'អតិថិជន',
        'Reports': 'របាយការណ៍',
        'Payments': 'ការទូទាត់',
        'Inventory': 'សារពើភណ្ឌ',
        'Staff': 'បុគ្គលិក',
        'Roles': 'តួនាទី',
        'Settings': 'ការកំណត់',
        'Settings overview': 'ទិដ្ឋភាពទូទៅការកំណត់',
        'Configure your store, account, and notification preferences.': 'កំណត់រចនាសម្ព័ន្ធហាង គណនី និងចំណូលចិត្តការជូនដំណឹងរបស់អ្នក។',
        'Store Information': 'ព័ត៌មានហាង',
        'Store name and contact details.': 'ឈ្មោះហាង និងព័ត៌មានទំនាក់ទំនង។',
        'Store name': 'ឈ្មោះហាង',
        'Contact email': 'អ៊ីមែលទំនាក់ទំនង',
        'Contact phone': 'ទូរស័ព្ទទំនាក់ទំនង',
        'Store address': 'អាសយដ្ឋានហាង',
        'Save store information': 'រក្សាទុកព័ត៌មានហាង',
        'General Settings': 'ការកំណត់ទូទៅ',
        'Choose the currency and time zone used by your store.': 'ជ្រើសរើសរូបិយប័ណ្ណ និងតំបន់ពេលវេលាសម្រាប់ហាងរបស់អ្នក។',
        'Currency': 'រូបិយប័ណ្ណ',
        'Time zone': 'តំបន់ពេលវេលា',
        'Time zone must match an available IANA time zone.': 'តំបន់ពេលវេលាត្រូវតែត្រូវគ្នានឹងតំបន់ពេលវេលា IANA ដែលមាន។',
        'Save general settings': 'រក្សាទុកការកំណត់ទូទៅ',
        'Notification Settings': 'ការកំណត់ការជូនដំណឹង',
        'Choose which email alerts this admin account receives.': 'ជ្រើសរើសការជូនដំណឹងតាមអ៊ីមែលដែលគណនីអ្នកគ្រប់គ្រងនេះនឹងទទួល។',
        'Order updates': 'បច្ចុប្បន្នភាពការបញ្ជាទិញ',
        'Receive email alerts about new orders.': 'ទទួលការជូនដំណឹងតាមអ៊ីមែលអំពីការបញ្ជាទិញថ្មី។',
        'Low-stock alerts': 'ការជូនដំណឹងស្តុកទាប',
        'Receive email alerts when products reach their minimum stock.': 'ទទួលការជូនដំណឹងតាមអ៊ីមែល នៅពេលផលិតផលឈានដល់កម្រិតស្តុកអប្បបរមា។',
        'Security alerts': 'ការជូនដំណឹងសុវត្ថិភាព',
        'Receive email alerts about important account security events.': 'ទទួលការជូនដំណឹងតាមអ៊ីមែលអំពីព្រឹត្តិការណ៍សុវត្ថិភាពគណនីសំខាន់ៗ។',
        'Save notification settings': 'រក្សាទុកការកំណត់ការជូនដំណឹង',
        'Profile Settings': 'ការកំណត់ប្រវត្តិរូប',
        'Update the name and email address associated with your admin account.': 'កែប្រែឈ្មោះ និងអាសយដ្ឋានអ៊ីមែលដែលភ្ជាប់ជាមួយគណនីអ្នកគ្រប់គ្រងរបស់អ្នក។',
        'Full name': 'ឈ្មោះពេញ',
        'Save profile settings': 'រក្សាទុកការកំណត់ប្រវត្តិរូប',
        'Security Settings': 'ការកំណត់សុវត្ថិភាព',
        'Change your password to keep your account secure.': 'ប្តូរពាក្យសម្ងាត់ ដើម្បីរក្សាសុវត្ថិភាពគណនីរបស់អ្នក។',
        'Current password': 'ពាក្យសម្ងាត់បច្ចុប្បន្ន',
        'New password': 'ពាក្យសម្ងាត់ថ្មី',
        'Confirm new password': 'បញ្ជាក់ពាក្យសម្ងាត់ថ្មី',
        'Save new password': 'រក្សាទុកពាក្យសម្ងាត់ថ្មី',
        'Use at least 8 characters and confirm your current password.': 'ប្រើយ៉ាងតិច ៨ តួអក្សរ និងបញ្ជាក់ពាក្យសម្ងាត់បច្ចុប្បន្នរបស់អ្នក។',
        'Please review the following:': 'សូមពិនិត្យចំណុចខាងក្រោម៖',
        'Store settings saved successfully.': 'បានរក្សាទុកការកំណត់ហាងដោយជោគជ័យ។',
        'Notification settings saved successfully.': 'បានរក្សាទុកការកំណត់ការជូនដំណឹងដោយជោគជ័យ។',
        'Profile settings saved successfully.': 'បានរក្សាទុកការកំណត់ប្រវត្តិរូបដោយជោគជ័យ។',
        'Password updated successfully.': 'បានធ្វើបច្ចុប្បន្នភាពពាក្យសម្ងាត់ដោយជោគជ័យ។',
        'USD — US Dollar': 'USD — ដុល្លារអាមេរិក',
        'KHR — Cambodian Riel': 'KHR — រៀលកម្ពុជា',
        'THB — Thai Baht': 'THB — បាតថៃ',
        'SGD — Singapore Dollar': 'SGD — ដុល្លារសិង្ហបុរី',
        'JPY — Japanese Yen': 'JPY — យ៉េនជប៉ុន',
        'EUR — Euro': 'EUR — អឺរ៉ូ',
        'GBP — Pound Sterling': 'GBP — ផោនអង់គ្លេស',
        'AUD — Australian Dollar': 'AUD — ដុល្លារអូស្ត្រាលី',
        'CAD — Canadian Dollar': 'CAD — ដុល្លារកាណាដា',
        'INR — Indian Rupee': 'INR — រូពីឥណ្ឌា',
        'Need a hand?': 'ត្រូវការជំនួយមែនទេ?',
        'Visit the help center for tips on managing your store.': 'ចូលមើលមជ្ឈមណ្ឌលជំនួយ ដើម្បីទទួលបានគន្លឹះក្នុងការគ្រប់គ្រងហាងរបស់អ្នក។',
        'Sign out': 'ចាកចេញ',
        'Sign out?': 'ចាកចេញមែនទេ?',
        'You’ll need to sign in again to continue managing your store.': 'អ្នកត្រូវចូលគណនីម្តងទៀត ដើម្បីបន្តគ្រប់គ្រងហាងរបស់អ្នក។',
        'Cancel': 'បោះបង់',
        'Authorized store team members only': 'សម្រាប់តែសមាជិកក្រុមហាងដែលមានសិទ្ធិប៉ុណ្ណោះ',
        'Display preferences': 'ចំណូលចិត្តការបង្ហាញ',
        'E-Store dashboard': 'ផ្ទាំងគ្រប់គ្រង E-Store',
        'E-Store Admin sign in': 'ចូលគណនីអ្នកគ្រប់គ្រង E-Store',
        'Main navigation': 'ម៉ឺនុយរុករកចម្បង',
        'Admin': 'អ្នកគ្រប់គ្រង',
        'Switch to dark mode': 'ប្តូរទៅរបៀបងងឹត',
        'Switch to light mode': 'ប្តូរទៅរបៀបភ្លឺ',
        'Are you sure you want to sign out?': 'តើអ្នកប្រាកដថាចង់ចាកចេញមែនទេ?',
        'Language': 'ភាសា',
        'English': 'អង់គ្លេស',
        'Open navigation': 'បើកម៉ឺនុយរុករក',
        'Close navigation': 'បិទម៉ឺនុយរុករក',
        'Admin profile menu': 'ម៉ឺនុយគណនីអ្នកគ្រប់គ្រង',
        'Available account emails': 'អាសយដ្ឋានអ៊ីមែលគណនីដែលមាន',
        'Search': 'ស្វែងរក',
        'Search the store': 'ស្វែងរកក្នុងហាង',
        'Search pages, products, and team members': 'ស្វែងរកទំព័រ ផលិតផល និងសមាជិកក្រុម',
        'Search pages, products, and team members.': 'ស្វែងរកទំព័រ ផលិតផល និងសមាជិកក្រុម។',
        'Search anything...': 'ស្វែងរកអ្វីក៏បាន...',
        'Close search': 'បិទការស្វែងរក',
        'Search results': 'លទ្ធផលស្វែងរក',
        'Press Enter to open the first result': 'ចុច Enter ដើម្បីបើកលទ្ធផលដំបូង',
        'Esc to close': 'ចុច Esc ដើម្បីបិទ',
        'Searching products and team members...': 'កំពុងស្វែងរកផលិតផល និងសមាជិកក្រុម...',
        'Matching records': 'កំណត់ត្រាដែលត្រូវគ្នា',
        'Open this section': 'បើកផ្នែកនេះ',
        'Page': 'ទំព័រ',
        'Pages': 'ទំព័រ',
        'Could not search records. Check your connection and try again.': 'មិនអាចស្វែងរកកំណត់ត្រាបានទេ។ សូមពិនិត្យការតភ្ជាប់ ហើយព្យាយាមម្តងទៀត។',
        'Notifications': 'ការជូនដំណឹង',
        'You’re all caught up on notifications.': 'អ្នកបានមើលការជូនដំណឹងទាំងអស់ហើយ។',
        'Store overview': 'ទិដ្ឋភាពទូទៅហាង',
        'Store workspace': 'កន្លែងធ្វើការហាង',
        'Welcome back': 'សូមស្វាគមន៍មកវិញ',
        'Sign in to manage your store and continue where you left off.': 'ចូលគណនីដើម្បីគ្រប់គ្រងហាង និងបន្តពីកន្លែងដែលអ្នកបានឈប់។',
        'Account emails': 'អ៊ីមែលគណនី',
        'Email address': 'អាសយដ្ឋានអ៊ីមែល',
        'Password': 'ពាក្យសម្ងាត់',
        'Enter your password': 'បញ្ចូលពាក្យសម្ងាត់',
        'Show password': 'បង្ហាញពាក្យសម្ងាត់',
        'Hide password': 'លាក់ពាក្យសម្ងាត់',
        'Remember me': 'ចងចាំខ្ញុំ',
        'Sign in': 'ចូលគណនី',
        'Your account is protected with secure sign-in.': 'គណនីរបស់អ្នកត្រូវបានការពារដោយការចូលគណនីប្រកបដោយសុវត្ថិភាព។',
        'E-Store Admin · Authorized store team members only': 'E-Store Admin · សម្រាប់តែសមាជិកក្រុមហាងដែលមានសិទ្ធិប៉ុណ្ណោះ',
        'Store management': 'ការគ្រប់គ្រងហាង',
        'Manage': 'គ្រប់គ្រង',
        'is ready': 'រួចរាល់ហើយ',
        'Connect its records and actions here.': 'ភ្ជាប់កំណត់ត្រា និងសកម្មភាពរបស់វានៅទីនេះ។',
        '. Connect its records and actions here.': '. ភ្ជាប់កំណត់ត្រា និងសកម្មភាពរបស់វានៅទីនេះ។',
        'This module is available at': 'ម៉ូឌុលនេះមាននៅ',
        'Product management': 'ការគ្រប់គ្រងផលិតផល',
        'Product Categories & Brands': 'ប្រភេទ និងម៉ាកផលិតផល',
        'Categories & Brands': 'ប្រភេទ និងម៉ាក',
        'Add the options that appear in product forms.': 'បន្ថែមជម្រើសដែលបង្ហាញក្នុងទម្រង់ផលិតផល។',
        'Back to products': 'ត្រឡប់ទៅផលិតផល',
        'Categories': 'ប្រភេទ',
        'Brands': 'ម៉ាក',
        'available': 'មាន',
        'Category name': 'ឈ្មោះប្រភេទ',
        'Brand name': 'ឈ្មោះម៉ាក',
        'Description': 'ការពិពណ៌នា',
        '(optional)': '(ជាជម្រើស)',
        'Add category': 'បន្ថែមប្រភេទ',
        'Add brand': 'បន្ថែមម៉ាក',
        'Categories (select at least one)': 'ប្រភេទ (ជ្រើសរើសយ៉ាងហោចណាស់មួយ)',
        '(select at least one)': '(ជ្រើសរើសយ៉ាងហោចណាស់មួយ)',
        'No categories yet. Add one above to make it selectable for products.': 'មិនទាន់មានប្រភេទទេ។ បន្ថែមប្រភេទខាងលើ ដើម្បីអាចជ្រើសរើសសម្រាប់ផលិតផល។',
        'No brands yet. Add one above to make it selectable for products.': 'មិនទាន់មានម៉ាកទេ។ បន្ថែមម៉ាកខាងលើ ដើម្បីអាចជ្រើសរើសសម្រាប់ផលិតផល។',
        'Products': 'ផលិតផល',
        'Manage product details, pricing, categories, brands, and SKUs.': 'គ្រប់គ្រងព័ត៌មានលម្អិត តម្លៃ ប្រភេទ ម៉ាក និង SKU របស់ផលិតផល។',
        'Manage categories & brands': 'គ្រប់គ្រងប្រភេទ និងម៉ាក',
        '+ Add product': '+ បន្ថែមផលិតផល',
        'Product catalog': 'បញ្ជីផលិតផល',
        'Product': 'ផលិតផល',
        'Category': 'ប្រភេទ',
        'Brand': 'ម៉ាក',
        'Model': 'ម៉ូដែល',
        'Selling price': 'តម្លៃលក់',
        'SKU': 'SKU',
        'Status': 'ស្ថានភាព',
        'Actions': 'សកម្មភាព',
        'No image available': 'មិនមានរូបភាព',
        'Unnamed product': 'ផលិតផលគ្មានឈ្មោះ',
        'Active': 'សកម្ម',
        'Inactive': 'អសកម្ម',
        'View': 'មើល',
        'Edit': 'កែសម្រួល',
        'No products yet': 'មិនទាន់មានផលិតផលទេ',
        'Your product catalog will appear here when product records are connected.': 'បញ្ជីផលិតផលរបស់អ្នកនឹងបង្ហាញនៅទីនេះ នៅពេលភ្ជាប់កំណត់ត្រាផលិតផល។',
        'Create your first product': 'បង្កើតផលិតផលដំបូងរបស់អ្នក',
        'Create Product': 'បង្កើតផលិតផល',
        'Add product details, media, specifications, and SKU information.': 'បន្ថែមព័ត៌មានផលិតផល រូបភាព លក្ខណៈបច្ចេកទេស និងព័ត៌មាន SKU។',
        'Please correct the following:': 'សូមកែតម្រូវចំណុចខាងក្រោម៖',
        'Product Information': 'ព័ត៌មានផលិតផល',
        'Product Name': 'ឈ្មោះផលិតផល',
        'Select a category': 'ជ្រើសរើសប្រភេទ',
        'Select a category first': 'សូមជ្រើសរើសប្រភេទជាមុន',
        'No brands available': 'មិនមានម៉ាកទេ',
        'Select a brand (optional)': 'ជ្រើសរើសម៉ាក (ជាជម្រើស)',
        'No brands available for this category.': 'មិនមានម៉ាកសម្រាប់ប្រភេទនេះទេ។',
        ['Add your first ' + 'category']: 'បន្ថែមប្រភេទដំបូងរបស់អ្នក',
        'Enter product name': 'បញ្ចូលឈ្មោះផលិតផល',
        'Enter model': 'បញ្ចូលម៉ូដែល',
        'Warranty Period': 'រយៈពេលធានា',
        'Example: 12 months': 'ឧទាហរណ៍៖ ១២ ខែ',
        'Selling Price': 'តម្លៃលក់',
        'Select a status': 'ជ្រើសរើសស្ថានភាព',
        'Describe the product, key features, and included items': 'ពិពណ៌នាអំពីផលិតផល លក្ខណៈសំខាន់ៗ និងរបស់ដែលរួមបញ្ចូល',
        'Product Images': 'រូបភាពផលិតផល',
        '+ Add image': '+ បន្ថែមរូបភាព',
        'Image URL': 'តំណរូបភាព',
        'Image Type': 'ប្រភេទរូបភាព',
        'Main': 'រូបភាពចម្បង',
        'Gallery': 'វិចិត្រសាល',
        'Thumbnail': 'រូបភាពតូច',
        'Display Order': 'លំដាប់បង្ហាញ',
        'Remove image': 'លុបរូបភាព',
        'Product Specifications': 'លក្ខណៈបច្ចេកទេសផលិតផល',
        '+ Add specification': '+ បន្ថែមលក្ខណៈបច្ចេកទេស',
        'Specification Name': 'ឈ្មោះលក្ខណៈបច្ចេកទេស',
        'Specification Value': 'តម្លៃលក្ខណៈបច្ចេកទេស',
        'Remove specification': 'លុបលក្ខណៈបច្ចេកទេស',
        'SKU Management': 'ការគ្រប់គ្រង SKU',
        'Enter SKU': 'បញ្ចូល SKU',
        'Barcode': 'បាកូដ',
        'Enter barcode': 'បញ្ចូលបាកូដ',
        'SKU Status': 'ស្ថានភាព SKU',
        'Product Details': 'ព័ត៌មានលម្អិតផលិតផល',
        'Product details': 'ព័ត៌មានលម្អិតផលិតផល',
        'Edit Product': 'កែសម្រួលផលិតផល',
        'Update product information, images, specifications, and SKU details.': 'កែប្រែព័ត៌មានផលិតផល រូបភាព លក្ខណៈបច្ចេកទេស និងព័ត៌មាន SKU។',
        'Save Changes': 'រក្សាទុកការផ្លាស់ប្តូរ',
        'Edit product': 'កែសម្រួលផលិតផល',
        'Product ID:': 'លេខសម្គាល់ផលិតផល៖',
        'Cost Price': 'ថ្លៃដើម',
        'No description provided.': 'មិនទាន់មានការពិពណ៌នាទេ។',
        'No product images have been added.': 'មិនទាន់បានបន្ថែមរូបភាពផលិតផលទេ។',
        'No specifications have been added.': 'មិនទាន់បានបន្ថែមលក្ខណៈបច្ចេកទេសទេ។',
        'Order': 'លំដាប់',
        'Inventory management': 'ការគ្រប់គ្រងសារពើភណ្ឌ',
        'Stock Management': 'ការគ្រប់គ្រងស្តុក',
        'Monitor product quantities and stock availability.': 'តាមដានចំនួនផលិតផល និងស្តុកដែលមាន។',
        'Stock in': 'បញ្ចូលស្តុក',
        'Record stock out': 'កត់ត្រាស្តុកចេញ',
        'Stock In': 'ស្តុកចូល',
        'Stock Out': 'ស្តុកចេញ',
        'Low Stock Alert': 'ការជូនដំណឹងស្តុកទាប',
        'Low Stock Alerts': 'ការជូនដំណឹងស្តុកទាប',
        'Inventory sections': 'ផ្នែកសារពើភណ្ឌ',
        'Product stock': 'ស្តុកផលិតផល',
        'product': 'ផលិតផល',
        'products': 'ផលិតផល',
        'tracked': 'បានតាមដាន',
        'Search inventory': 'ស្វែងរកសារពើភណ្ឌ',
        'Search product...': 'ស្វែងរកផលិតផល...',
        'Add opening stock': 'បន្ថែមស្តុកដំបូង',
        'Quantity': 'ចំនួន',
        'Reserved stock': 'ស្តុកបានបម្រុងទុក',
        'Minimum stock': 'ស្តុកអប្បបរមា',
        'Save opening stock': 'រក្សាទុកស្តុកដំបូង',
        'All products already have stock records.': 'ផលិតផលទាំងអស់មានកំណត់ត្រាស្តុករួចហើយ។',
        'Create a product before adding its opening stock.': 'សូមបង្កើតផលិតផល មុនពេលបន្ថែមស្តុកដំបូង។',
        'Product ID': 'លេខសម្គាល់ផលិតផល',
        'Available Stock': 'ស្តុកដែលមាន',
        'Reserved Stock': 'ស្តុកបានបម្រុងទុក',
        'Minimum Stock': 'ស្តុកអប្បបរមា',
        'Updated Date': 'កាលបរិច្ឆេទកែប្រែ',
        'No stock records yet. Add opening stock for a product to get started.': 'មិនទាន់មានកំណត់ត្រាស្តុកទេ។ បន្ថែមស្តុកដំបូងសម្រាប់ផលិតផល ដើម្បីចាប់ផ្តើម។',
        'Record deliveries and review incoming inventory movements.': 'កត់ត្រាការដឹកជញ្ជូន និងពិនិត្យចលនាស្តុកចូល។',
        'Receive stock': 'ទទួលស្តុក',
        'Add stock to an existing product inventory record.': 'បន្ថែមស្តុកទៅកាន់កំណត់ត្រាសារពើភណ្ឌផលិតផលដែលមានស្រាប់។',
        'Quantity received': 'ចំនួនទទួលបាន',
        'Reason': 'មូលហេតុ',
        'Record stock in': 'កត់ត្រាស្តុកចូល',
        'Add opening stock from Stock Management before recording a delivery.': 'បន្ថែមស្តុកដំបូងពីការគ្រប់គ្រងស្តុក មុនពេលកត់ត្រាការដឹកជញ្ជូន។',
        'Movement ID': 'លេខសម្គាល់ចលនា',
        'Movement Type': 'ប្រភេទចលនា',
        'Recorded By': 'កត់ត្រាដោយ',
        'Movement Date': 'កាលបរិច្ឆេទចលនា',
        'No stock-in movements have been recorded.': 'មិនទាន់មានកំណត់ត្រាចលនាស្តុកចូលទេ។',
        'Record shipments, damages, and other stock reductions.': 'កត់ត្រាការដឹកជញ្ជូន ការខូចខាត និងការថយចុះស្តុកផ្សេងៗ។',
        'Remove stock': 'ដកស្តុក',
        'Stock-out quantities cannot exceed available stock.': 'ចំនួនស្តុកចេញមិនអាចលើសពីស្តុកដែលមានទេ។',
        'Quantity removed': 'ចំនួនដែលបានដកចេញ',
        'Add opening stock from Stock Management before recording a stock-out movement.': 'បន្ថែមស្តុកដំបូងពីការគ្រប់គ្រងស្តុក មុនពេលកត់ត្រាចលនាស្តុកចេញ។',
        'No stock-out movements have been recorded.': 'មិនទាន់មានកំណត់ត្រាចលនាស្តុកចេញទេ។',
        'Review products that require restocking.': 'ពិនិត្យផលិតផលដែលត្រូវការបំពេញស្តុក។',
        'Active alerts': 'ការជូនដំណឹងសកម្ម',
        'Current Stock': 'ស្តុកបច្ចុប្បន្ន',
        'Alert Status': 'ស្ថានភាពជូនដំណឹង',
        'Created Date': 'កាលបរិច្ឆេទបង្កើត',
        'No low-stock products. Alerts appear when available stock falls below the minimum.': 'មិនមានផលិតផលស្តុកទាបទេ។ ការជូនដំណឹងនឹងបង្ហាញនៅពេលស្តុកដែលមានទាបជាងកម្រិតអប្បបរមា។',
        'Sales Overview': 'ទិដ្ឋភាពទូទៅការលក់',
        'Sales and revenue totals for the selected date range.': 'សរុបការលក់ និងចំណូលសម្រាប់រយៈពេលដែលបានជ្រើសរើស។',
        'Total Sales': 'ការលក់សរុប',
        'Total Revenue': 'ចំណូលសរុប',
        'Total Orders': 'ការបញ្ជាទិញសរុប',
        'Sales Date': 'កាលបរិច្ឆេទលក់',
        'Customer Statistics': 'ស្ថិតិអតិថិជន',
        'Customer counts and recent customer activity.': 'ចំនួនអតិថិជន និងសកម្មភាពអតិថិជនថ្មីៗ។',
        'Total Customers': 'អតិថិជនសរុប',
        'Active Customers': 'អតិថិជនសកម្ម',
        'New Customers': 'អតិថិជនថ្មី',
        'Inventory Statistics': 'ស្ថិតិសារពើភណ្ឌ',
        'Product and stock availability across your catalog.': 'ភាពអាចរកបាននៃផលិតផល និងស្តុកក្នុងបញ្ជីរបស់អ្នក។',
        'Total Products': 'ផលិតផលសរុប',
        'Low Stock Products': 'ផលិតផលស្តុកទាប',
        'Order Statistics': 'ស្ថិតិការបញ្ជាទិញ',
        'Order counts grouped by their current status.': 'ចំនួនការបញ្ជាទិញតាមស្ថានភាពបច្ចុប្បន្ន។',
        'Pending Orders': 'ការបញ្ជាទិញរង់ចាំ',
        'Confirmed Orders': 'ការបញ្ជាទិញបានបញ្ជាក់',
        'Preparing Orders': 'ការបញ្ជាទិញកំពុងរៀបចំ',
        'Shipped Orders': 'ការបញ្ជាទិញបានដឹកជញ្ជូន',
        'Completed Orders': 'ការបញ្ជាទិញបានបញ្ចប់',
        'Cancelled Orders': 'ការបញ្ជាទិញបានបោះបង់',
        'Partial data': 'ទិន្នន័យមួយផ្នែក',
        'Unavailable': 'មិនទាន់មាន',
        'Product counts use live records. Stock metrics appear after opening stock is entered. Sales, customer, and order metrics remain unavailable until their data sources are connected.': 'ចំនួនផលិតផលប្រើកំណត់ត្រាបច្ចុប្បន្ន។ ស្ថិតិស្តុកនឹងបង្ហាញបន្ទាប់ពីបញ្ចូលស្តុកដំបូង។ ស្ថិតិការលក់ អតិថិជន និងការបញ្ជាទិញមិនទាន់មានទេ រហូតដល់ភ្ជាប់ប្រភពទិន្នន័យ។',
        'Team Member': 'សមាជិកក្រុម',
        'Team member': 'សមាជិកក្រុម',
        'Manage Customers for your store.': 'គ្រប់គ្រងអតិថិជនសម្រាប់ហាងរបស់អ្នក។',
        'Manage Orders for your store.': 'គ្រប់គ្រងការបញ្ជាទិញសម្រាប់ហាងរបស់អ្នក។',
        'Manage Payments for your store.': 'គ្រប់គ្រងការទូទាត់សម្រាប់ហាងរបស់អ្នក។',
        'Manage Reports for your store.': 'គ្រប់គ្រងរបាយការណ៍សម្រាប់ហាងរបស់អ្នក។',
        'Manage Roles for your store.': 'គ្រប់គ្រងតួនាទីសម្រាប់ហាងរបស់អ្នក។',
        'Manage Settings for your store.': 'គ្រប់គ្រងការកំណត់សម្រាប់ហាងរបស់អ្នក។',
        'Manage Staff for your store.': 'គ្រប់គ្រងបុគ្គលិកសម្រាប់ហាងរបស់អ្នក។',
        'Category added successfully.': 'បានបន្ថែមប្រភេទដោយជោគជ័យ។',
        'Brand added successfully.': 'បានបន្ថែមម៉ាកដោយជោគជ័យ។',
        'Product created successfully.': 'បានបង្កើតផលិតផលដោយជោគជ័យ។',
        'Product updated successfully.': 'បានកែប្រែផលិតផលដោយជោគជ័យ។',
        'Opening stock saved successfully.': 'បានរក្សាទុកស្តុកដំបូងដោយជោគជ័យ។',
        'Stock received successfully.': 'បានទទួលស្តុកដោយជោគជ័យ។',
        'Stock removed successfully.': 'បានដកស្តុកដោយជោគជ័យ។',
        'Example: Screen size': 'ឧទាហរណ៍៖ ទំហំអេក្រង់',
        'Example: 6.5 inches': 'ឧទាហរណ៍៖ ៦.៥ អ៊ីញ',
        'e.g. Accessories': 'ឧ. គ្រឿងបន្ថែម',
        'e.g. Example Brand': 'ឧ. ម៉ាកគំរូ',
        'e.g. Supplier delivery': 'ឧ. ការដឹកជញ្ជូនពីអ្នកផ្គត់ផ្គង់',
        'e.g. Customer order': 'ឧ. ការបញ្ជាទិញរបស់អតិថិជន',
        'Critical': 'ធ្ងន់ធ្ងរ',
        'Low': 'ទាប',
        'Next': 'បន្ទាប់',
        'Previous': 'មុន',
        'No results found for': 'រកមិនឃើញលទ្ធផលសម្រាប់',
        'The selected brand must be associated with the selected category.': 'ម៉ាកដែលបានជ្រើសរើសត្រូវតែភ្ជាប់ជាមួយប្រភេទដែលបានជ្រើសរើស។',
        'The stock-out quantity cannot exceed available stock.': 'ចំនួនស្តុកចេញមិនអាចលើសពីស្តុកដែលមានទេ។',
        'The resulting stock quantity exceeds the supported limit.': 'ចំនួនស្តុកលទ្ធផលលើសពីកម្រិតដែលអាចគាំទ្របាន។',
        'The email or password is incorrect.': 'អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវទេ។',
        'Opening stock': 'ស្តុកដំបូង',
        'Select a product': 'ជ្រើសរើសផលិតផល',
        'Supplier delivery': 'ការដឹកជញ្ជូនពីអ្នកផ្គត់ផ្គង់',
        'Customer order': 'ការបញ្ជាទិញរបស់អតិថិជន'
    };

    var originalText = new WeakMap();
    var appliedText = new WeakMap();
    var originalAttributes = new WeakMap();
    var appliedAttributes = new WeakMap();
    var language = document.documentElement.lang === 'km' ? 'km' : 'en';

    function translate(value) {
        var trimmed = value.trim().replace(/\s+/g, ' ');
        if (!trimmed) {
            return value;
        }

        var translated = translations[trimmed];
        if (!translated) {
            var welcome = trimmed.match(/^Welcome back, (.+)\. Here is your store at a glance\.$/);
            var count = trimmed.match(/^(\d+) (product|products) tracked$/);
            var lowStockCount = trimmed.match(/^(\d+) (product|products) below minimum stock$/);
            var searchEmpty = trimmed.match(/^No results found for "(.+)"\.$/);
            var availableCount = trimmed.match(/^(\d+) available$/);
            var productTotal = trimmed.match(/^(\d+) products?$/);
            var availableProduct = trimmed.match(/^(.+) \((\d+) available\)$/);
            var productId = trimmed.match(/^Product ID: (.+)$/);
            var matchingResults = trimmed.match(/^(\d+) matching results\.$/);
            var placeholderReady = trimmed.match(/^(.+) is ready$/);
            var placeholderPage = trimmed.match(/^(.+) page$/);
            var pageTitle = trimmed.match(/^(.+) \| E-Store Admin$/);
            var validation = translateValidation(trimmed);

            if (validation) {
                translated = validation;
            } else if (welcome) {
                translated = 'សូមស្វាគមន៍មកវិញ, ' + welcome[1] + '។ នេះជាទិដ្ឋភាពទូទៅនៃហាងរបស់អ្នក។';
            } else if (count) {
                translated = count[1] + ' ផលិតផលបានតាមដាន';
            } else if (lowStockCount) {
                translated = countKhmer(lowStockCount[1]) + ' ផលិតផលមានស្តុកទាបជាងកម្រិតអប្បបរមា';
            } else if (availableCount) {
                translated = availableCount[1] + ' មាន';
            } else if (productTotal) {
                translated = productTotal[1] + ' ផលិតផល';
            } else if (availableProduct) {
                translated = availableProduct[1] + ' (' + countKhmer(availableProduct[2]) + ' មាន)';
            } else if (productId) {
                translated = 'លេខសម្គាល់ផលិតផល៖ ' + productId[1];
            } else if (matchingResults) {
                translated = countKhmer(matchingResults[1]) + ' លទ្ធផលដែលត្រូវគ្នា។';
            } else if (placeholderReady) {
                translated = translate(placeholderReady[1]) + ' រួចរាល់ហើយ';
            } else if (placeholderPage) {
                translated = translate(placeholderPage[1]) + ' ទំព័រ';
            } else if (pageTitle) {
                translated = translate(pageTitle[1]) + ' | អ្នកគ្រប់គ្រង E-Store';
            } else if (searchEmpty) {
                translated = 'រកមិនឃើញលទ្ធផលសម្រាប់ "' + searchEmpty[1] + '"។';
            }
        }

        if (!translated) {
            return value;
        }

        var leadingWhitespace = value.match(/^\s*/)[0];
        var trailingWhitespace = value.match(/\s*$/)[0];
        return leadingWhitespace + translated + trailingWhitespace;
    }

    function translateValidation(message) {
        var fieldNames = {
            email: 'អ៊ីមែល',
            password: 'ពាក្យសម្ងាត់',
            name: 'ឈ្មោះ',
            store_name: 'ឈ្មោះហាង',
            contact_email: 'អ៊ីមែលទំនាក់ទំនង',
            contact_phone: 'ទូរស័ព្ទទំនាក់ទំនង',
            address: 'អាសយដ្ឋាន',
            currency: 'រូបិយប័ណ្ណ',
            timezone: 'តំបន់ពេលវេលា',
            current_password: 'ពាក្យសម្ងាត់បច្ចុប្បន្ន',
            new_password: 'ពាក្យសម្ងាត់ថ្មី',
            'store name': 'ឈ្មោះហាង',
            'contact email': 'អ៊ីមែលទំនាក់ទំនង',
            'contact phone': 'ទូរស័ព្ទទំនាក់ទំនង',
            'current password': 'ពាក្យសម្ងាត់បច្ចុប្បន្ន',
            'new password': 'ពាក្យសម្ងាត់ថ្មី',
            category_id: 'ប្រភេទ',
            brand_id: 'ម៉ាក',
            product_id: 'ផលិតផល',
            quantity: 'ចំនួន',
            reserved_quantity: 'ចំនួនស្តុកបម្រុង',
            minimum_quantity: 'ចំនួនស្តុកអប្បបរមា',
            reason: 'មូលហេតុ',
            cost_price: 'ថ្លៃដើម',
            selling_price: 'តម្លៃលក់',
            sku: 'SKU',
            barcode: 'បាកូដ',
            sku_status: 'ស្ថានភាព SKU',
            status: 'ស្ថានភាព'
        };
        var required = message.match(/^The (.+) field is required\.$/);
        var duplicate = message.match(/^The (.+) has already been taken\.$/);
        var invalid = message.match(/^The selected (.+) is invalid\.$/);
        var minimum = message.match(/^The (.+?)(?: field)? must be at least ([\d.]+)\.$/);
        var maximum = message.match(/^The (.+?)(?: field)? may not be greater than ([\d.]+) characters?\.$/);
        var typeError = message.match(/^The (.+?)(?: field)? must be (a string|an integer|a number|an array|a valid email address|a valid URL)\.$/);
        var field = required && required[1] || duplicate && duplicate[1] || invalid && invalid[1]
            || minimum && minimum[1] || maximum && maximum[1] || typeError && typeError[1];
        var translatedField = field && (fieldNames[field] || field.replace(/_/g, ' '));

        if (required) {
            return 'សូមបញ្ចូល' + translatedField + '។';
        }
        if (duplicate) {
            return translatedField + 'នេះត្រូវបានប្រើរួចហើយ។';
        }
        if (invalid) {
            return 'សូមជ្រើសរើស' + translatedField + 'ដែលត្រឹមត្រូវ។';
        }
        if (minimum) {
            return translatedField + 'ត្រូវតែមានតម្លៃយ៉ាងតិច ' + countKhmer(minimum[2]) + '។';
        }
        if (maximum) {
            return translatedField + 'មិនអាចលើសពី ' + countKhmer(maximum[2]) + ' តួអក្សរទេ។';
        }
        if (typeError) {
            var types = {
                'a string': 'ជាអក្សរ',
                'an integer': 'ជាចំនួនគត់',
                'a number': 'ជាលេខ',
                'an array': 'ជាបញ្ជី',
                'a valid email address': 'ជាអាសយដ្ឋានអ៊ីមែលត្រឹមត្រូវ',
                'a valid URL': 'ជាតំណ URL ត្រឹមត្រូវ'
            };
            return translatedField + 'ត្រូវតែ' + types[typeError[2]] + '។';
        }
        if (message === 'The stock-out quantity cannot exceed available stock.') {
            return translations[message];
        }
        if (message === 'The resulting stock quantity exceeds the supported limit.') {
            return translations[message];
        }
        if (message === 'The selected brand must be associated with the selected category.') {
            return translations[message];
        }
        if (message === 'The email or password is incorrect.') {
            return translations[message];
        }
        if (message === 'The current password is incorrect.') {
            return 'ពាក្យសម្ងាត់បច្ចុប្បន្នមិនត្រឹមត្រូវទេ។';
        }
        if (message === 'The new password field confirmation does not match.') {
            return 'ការបញ្ជាក់ពាក្យសម្ងាត់ថ្មីមិនត្រូវគ្នាទេ។';
        }
        if (message === 'The new password field and current password must be different.') {
            return 'ពាក្យសម្ងាត់ថ្មីត្រូវតែខុសពីពាក្យសម្ងាត់បច្ចុប្បន្ន។';
        }

        var attempts = message.match(/^Too many login attempts\. Please try again in (\d+) seconds?\.$/);
        if (attempts) {
            return 'មានការព្យាយាមចូលច្រើនដងពេក។ សូមព្យាយាមម្តងទៀតក្នុងរយៈពេល ' + countKhmer(attempts[1]) + ' វិនាទី។';
        }

        return null;
    }

    function countKhmer(value) {
        return value.replace(/\d/g, function (digit) {
            return '០១២៣៤៥៦៧៨៩'[Number(digit)];
        });
    }

    function translateTextNode(node) {
        if (node.parentElement && node.parentElement.closest('[data-local-date]')) {
            appliedText.set(node, node.nodeValue);
            return;
        }

        if (!originalText.has(node)) {
            originalText.set(node, node.nodeValue);
        } else if (node.nodeValue !== appliedText.get(node)) {
            originalText.set(node, node.nodeValue);
        }

        var original = originalText.get(node);
        var next = language === 'km' ? translate(original) : original;
        if (node.nodeValue !== next) {
            node.nodeValue = next;
        }
        appliedText.set(node, next);
    }

    function translateAttribute(element, attribute) {
        var current = element.getAttribute(attribute);
        if (current === null) {
            return;
        }

        var saved = originalAttributes.get(element) || {};
        var applied = appliedAttributes.get(element) || {};
        if (!(attribute in saved) || current !== applied[attribute]) {
            saved[attribute] = current;
        }

        var original = saved[attribute];
        var next = language === 'km' ? translate(original) : original;
        if (current !== next) {
            element.setAttribute(attribute, next);
        }
        originalAttributes.set(element, saved);
        applied[attribute] = next;
        appliedAttributes.set(element, applied);
    }

    function translateRoot(root) {
        if (!root || root.nodeType !== Node.ELEMENT_NODE) {
            return;
        }

        var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
            acceptNode: function (node) {
                var parent = node.parentElement;
                if (!parent || parent.closest('script, style, textarea, [data-ui-control], [data-no-translate], [data-local-date]')) {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            }
        });

        var textNodes = [];
        while (walker.nextNode()) {
            textNodes.push(walker.currentNode);
        }
        textNodes.forEach(translateTextNode);

        var elements = [root].concat(Array.prototype.slice.call(root.querySelectorAll('*')));
        elements.forEach(function (element) {
            ['aria-label', 'placeholder', 'title', 'alt', 'data-toast'].forEach(function (attribute) {
                translateAttribute(element, attribute);
            });
        });
    }

    function updateControls() {
        var themeButton = document.getElementById('themeToggle');
        var languageSelect = document.getElementById('languageSelect');
        var isDark = document.documentElement.dataset.theme === 'dark';

        if (themeButton) {
            var themeText = language === 'km'
                ? (isDark ? 'ប្តូរទៅរបៀបភ្លឺ' : 'ប្តូរទៅរបៀបងងឹត')
                : (isDark ? 'Switch to light mode' : 'Switch to dark mode');
            var themeLabel = themeButton.querySelector('.admin-preference-theme-label');
            if (themeLabel) {
                themeLabel.textContent = themeText;
            } else {
                themeButton.textContent = themeText;
            }
            themeButton.setAttribute('aria-label', themeText);
        }

        if (languageSelect) {
            languageSelect.value = language;
            languageSelect.setAttribute('aria-label', language === 'km' ? 'ភាសា' : 'Language');
        }

        document.documentElement.lang = language;

        var metaTheme = document.querySelector('meta[name="theme-color"]');
        if (metaTheme) {
            metaTheme.setAttribute('content', isDark ? '#151e25' : '#0b7285');
        }

        document.querySelectorAll('[data-local-date]').forEach(function (element) {
            var date = new Date(element.getAttribute('data-local-date'));
            if (!Number.isNaN(date.getTime())) {
                if (language === 'km') {
                    var weekDays = ['អាទិត្យ', 'ចន្ទ', 'អង្គារ', 'ពុធ', 'ព្រហស្បតិ៍', 'សុក្រ', 'សៅរ៍'];
                    var months = ['មករា', 'កុម្ភៈ', 'មីនា', 'មេសា', 'ឧសភា', 'មិថុនា', 'កក្កដា', 'សីហា', 'កញ្ញា', 'តុលា', 'វិច្ឆិកា', 'ធ្នូ'];
                    element.textContent = weekDays[date.getDay()] + ', ' +
                        countKhmer(String(date.getDate())) + ' ' + months[date.getMonth()] + ' ' +
                        countKhmer(String(date.getFullYear()));
                } else {
                    element.textContent = new Intl.DateTimeFormat('en-US', {
                        weekday: 'short',
                        month: 'short',
                        day: 'numeric',
                        year: 'numeric'
                    }).format(date);
                }
            }
        });
    }

    function setLanguage(nextLanguage) {
        language = nextLanguage === 'km' ? 'km' : 'en';
        localStorage.setItem('admin-language', language);
        translateRoot(document.documentElement);
        updateControls();
    }

    function setTheme(theme) {
        var nextTheme = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.dataset.theme = nextTheme;
        localStorage.setItem('admin-theme', nextTheme);
        updateControls();
    }

    window.AdminUi = {
        t: function (value) {
            return language === 'km' ? translate(value) : value;
        },
        language: function () {
            return language;
        }
    };

    translateRoot(document.documentElement);
    updateControls();

    var themeButton = document.getElementById('themeToggle');
    var languageSelect = document.getElementById('languageSelect');

    if (themeButton) {
        themeButton.addEventListener('click', function () {
            setTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
        });
    }

    if (languageSelect) {
        languageSelect.addEventListener('change', function () {
            setLanguage(languageSelect.value);
        });
    }

    new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            if (mutation.type === 'characterData') {
                translateTextNode(mutation.target);
            } else {
                mutation.addedNodes.forEach(function (node) {
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        translateRoot(node);
                    } else if (node.nodeType === Node.TEXT_NODE) {
                        translateTextNode(node);
                    }
                });
            }
        });
    }).observe(document.body, {
        attributes: true,
        attributeFilter: ['aria-label', 'placeholder', 'title', 'alt', 'data-toast'],
        childList: true,
        characterData: true,
        subtree: true
    });

    window.addEventListener('storage', function (event) {
        if (event.key === 'admin-language' && event.newValue !== null) {
            setLanguage(event.newValue);
        } else if (event.key === 'admin-theme' && event.newValue !== null) {
            setTheme(event.newValue);
        }
    });
}());
