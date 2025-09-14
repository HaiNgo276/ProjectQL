import { configureStore, combineReducers } from "@reduxjs/toolkit";
import { persistStore, persistReducer, FLUSH, REHYDRATE, PAUSE, PERSIST, PURGE, REGISTER } from "redux-persist"
import storage from "redux-persist/lib/storage"
import authReducer from './slices/auth.slice'
import { useDispatch, useSelector } from "react-redux";
import type {TypedUseSelectorHook} from "react-redux"

const authPersistConfig = {
    key: 'auth',
    storage,
    whitelist: ["accessToken", "expiresAt", "isAuthenticated", "user", "isLoading"]
}

const rootReducer = combineReducers({
    auth: persistReducer(authPersistConfig, authReducer),
})

const rootPersistConfig = {
    key: 'root',
    storage,
    blacklist: ['auth']
}

const persistedReducer = persistReducer(rootPersistConfig, rootReducer)

export const store = configureStore({
    reducer: persistedReducer,
    middleware: (getDefaultMiddleware) => getDefaultMiddleware({
        serializableCheck: {
            ignoredActions: [FLUSH, REHYDRATE, PAUSE, PERSIST, PURGE, REGISTER]
        }
    })
})

export const persistor = persistStore(store)
export type RootState = ReturnType<typeof store.getState>
export type AppDispatch = typeof store.dispatch

export const useAppDispatch = () => useDispatch<AppDispatch>()
export const useAppSelector: TypedUseSelectorHook<RootState> = useSelector