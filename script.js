// ===== DATABASE CONNECTION - REAL VERSION =====

/**
 * Fetch REAL data from database via PHP API
 * @param {string} endpoint - Data type (portfolio, activities, skills, social, stats)
 * @returns {Promise<any>} Real data from database
 */
async function fetchFromDatabase(endpoint) {
    console.log(`📡 Fetching ${endpoint} from database...`);
    
    try {
        // Build API URL - PASTIKAN PATH BENAR!
        const apiUrl = `api/get_data.php?type=${endpoint}&_=${Date.now()}`;
        
        console.log(`🌐 API Request: ${apiUrl}`);
        
        // Fetch from real PHP API
        const response = await fetch(apiUrl, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Cache-Control': 'no-cache'
            },
            cache: 'no-store'
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const result = await response.json();
        console.log(`📊 API Response for ${endpoint}:`, result);
        
        if (result.success && result.data) {
            console.log(`✅ Successfully fetched ${endpoint}: ${result.count} items`);
            return result.data;
        } else {
            throw new Error(result.message || 'Invalid API response');
        }
        
    } catch (error) {
        console.error(`❌ Failed to fetch ${endpoint} from database:`, error);
        
        // Show user-friendly error
        if (endpoint === 'portfolio') {
            showErrorMessage(`Gagal memuat data portfolio. Error: ${error.message}`);
        }
        
        // Fallback: Return empty array instead of mock data
        return [];
    }
}

/**
 * Load ALL data from database
 */
async function loadAllData() {
    console.log('🚀 Loading ALL data from database...');
    
    try {
        // Load data in parallel from REAL database
        const [portfolio, activities, skills, social, stats] = await Promise.all([
            fetchFromDatabase('portfolio'),
            fetchFromDatabase('activities'),
            fetchFromDatabase('skills'),
            fetchFromDatabase('social'),
            fetchFromDatabase('stats')
        ]);
        
        // Store in global variables
        window.portfolioData = portfolio || [];
        window.activitiesData = activities || [];
        window.skillsData = skills || [];
        window.socialData = social || [];
        window.statsData = stats || {};
        
        console.log('🎉 REAL Data loaded from database:', {
            portfolio: window.portfolioData.length,
            activities: window.activitiesData.length,
            skills: window.skillsData.length,
            social: window.socialData.length,
            stats: Object.keys(window.statsData).length
        });
        
        // Update UI with real data
        updateUIWithRealData();
        
        return true;
        
    } catch (error) {
        console.error('💥 Failed to load all data:', error);
        showErrorMessage('Gagal memuat data dari database. Silakan refresh halaman.');
        return false;
    }
}

/**
 * Update UI with real database data
 */
function updateUIWithRealData() {
    // Update portfolio section
    if (window.portfolioData && window.portfolioData.length > 0) {
        renderPortfolioItems(window.portfolioData);
    }
    
    // Update activities section
    if (window.activitiesData && window.activitiesData.length > 0) {
        renderActivitiesItems(window.activitiesData);
    }
    
    // Update skills section
    if (window.skillsData && window.skillsData.length > 0) {
        renderSkillsItems(window.skillsData);
    }
    
    // Update social links
    if (window.socialData && window.socialData.length > 0) {
        renderSocialLinks(window.socialData);
    }
    
    // Update statistics
    if (window.statsData) {
        updateStatisticsWithRealData(window.statsData);
    }
    
    // Update counters
    updateCounters();
}